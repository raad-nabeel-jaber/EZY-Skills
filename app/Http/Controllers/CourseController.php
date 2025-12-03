<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Notifications\CourseEnrolled;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Notification;
use App\Models\User;

class CourseController extends Controller
{
    public function publicIndex(Request $request)
    {
        $courses = $this->filterCourses($request)->get();

        return view('pages.courses', compact('courses'));
    }

    public function search(Request $request): JsonResponse
    {
        $courses = $this->filterCourses($request)
            ->get()
            ->map(function ($course) {
                return [
                    'id' => $course->id,
                    'name' => $course->name,
                    'description' => Str::limit($course->description, 160),
                    'image_url' => $course->image ? asset('storage/' . $course->image) : null,
                    'status' => $course->status,
                ];
            });

        return response()->json(['courses' => $courses]);
    }

    protected function filterCourses(Request $request)
    {
        return Course::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->input('q');
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::all();
        return view('dashboard.course', compact('courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request)
    {
        $teacherId = Auth::id();
        $data = $request->validated();
        if($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $name = str_replace(' ', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)));
            $fileName = $name . '_' . time() . '.' . $extension;
            $path = $request->file('image')->storeAs('course', $fileName, 'public');
            $data['image'] = $path;
        }
        $data['teacher_id'] = $teacherId;
        $course = Course::create($data);
        return response()->json([
            'success' => 'Course created successfully',
            'course' => $course
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $course = Course::findOrFail($id);
        return response()->json($course, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, string $id)
    {
        $data = $request->validated();
        if($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $name = str_replace(' ', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)));
            $fileName = $name . '_' . time() . '.' . $extension;
            $path = $file->storeAs('course', $fileName, 'public');
            $data['image'] = $path;
        }
        $course = Course::findOrFail($id);
        $course->update($data);

        return response()->json([
            'success' => 'Course updated successfully',
            'course' => $course
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return response()->json([
            'success' => 'Course deleted successfully',
            'id' => $id
        ]);
    }

    public function getTeacherCourses()
    {
        $teacherId = Auth::id();
        $courses = Course::where('teacher_id', $teacherId)->get();
        return response()->json($courses, 200);
    }

    public function teacherDashboard()
    {
        $teacherId = Auth::id();
        $courses = Course::where('teacher_id', $teacherId)->get();

        return view('dashboard.teacher', compact('courses'));
    }

    public function teacherStudents()
    {
        $teacherId = Auth::id();
        // paginate so each page shows a single course (one course per page)
        $perPage = 1;
        $courses = Course::with('users')->where('teacher_id', $teacherId)->paginate($perPage)->withQueryString();

        return view('dashboard.teacher-students', compact('courses'));
    }

    public function teacherNotifications()
    {
        $user = Auth::user();
        /** @var \App\Models\User $user */
        $notifications = $user
            ->notifications()
            ->with('notifiable')
            ->latest()
            ->get();

        if (request('json')) {
            return response()->json([
                'notifications' => $notifications->map(fn($n) => [
                    'id' => $n->id,
                    'message' => data_get($n->data, 'message'),
                    'user_name' => data_get($n->data, 'user_name'),
                    'course_name' => data_get($n->data, 'course_name'),
                    'created_at' => $n->created_at->diffForHumans(),
                ])
            ]);
        }

        return view('dashboard.teacher-notifications', compact('notifications'));
    }

    public function deleteNotification(DatabaseNotification $notification)
    {
        $user = Auth::user();
        if ($notification->notifiable_id !== $user->id || $notification->notifiable_type !== get_class($user)) {
            abort(403);
        }

        $notification->delete();

        return redirect()->back()->with('status', 'Notification deleted successfully');
    }

    public function enroll(Request $request, Course $course): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        if ($user->courses()->where('course_id', $course->id)->exists()) {
            return response()->json(['message' => 'You are already enrolled in this course.'], 409);
        }

        if (!$user->price) {
            return response()->json([
                'message' => 'Please choose a pricing plan before enrolling in courses.',
                'requires_plan' => true,
                'redirect' => route('price')
            ], 422);
        }

        $limit = optional($user->price)->course_limit;
        if ($limit !== null && $limit > 0) {
            $currentCount = $user->courses()->count();
            if ($currentCount >= $limit) {
                return response()->json([
                    'message' => 'You have reached the maximum number of courses for your plan.'
                ], 422);
            }
        }

        // set expires_at based on user's pricing plan duration (if provided)
        $expiresAt = null;
        if ($user->price && isset($user->price->deration) && $user->price->deration > 0) {
            $expiresAt = now()->addDays((int) $user->price->deration);
        }

        $attachData = [
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if ($expiresAt) {
            $attachData['expires_at'] = $expiresAt;
        }

        $user->courses()->attach($course->id, $attachData);

        $course->load('teacher');
        if ($course->teacher) {
            $course->teacher->notify(new CourseEnrolled($course, $user));
        }

        return response()->json([
            'message' => 'Enrolled successfully!',
            'course' => $course->only(['id', 'name'])
        ]);
    }
}
