<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Course;
use App\Models\User;

class CourseEnrolled extends Notification
{
    use Queueable;

    public function __construct(private Course $course, private User $student)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'course_id' => $this->course->id,
            'course_name' => $this->course->name,
            'user_id' => $this->student->id,
            'user_name' => $this->student->name,
            'message' => $this->student->name . ' enrolled in ' . $this->course->name,
            'type' => 'course_enrolled',
            'created_at' => now()->toISOString(),
        ];
    }

    public function broadcastType(): string
    {
        return 'course.enrolled';
    }
}
