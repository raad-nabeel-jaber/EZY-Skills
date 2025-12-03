@extends('layouts.teacher')

@section('title', 'My Students')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h2 class="page-title">Students in Your Courses</h2>
            <p class="text-muted">Review the learners enrolled in each of your courses.</p>
        </div>
    </div>

    @forelse(($courses ?? collect()) as $course)
        <div class="admin-card mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <h4 class="mb-0">{{ $course->name }}</h4>
                    <small class="text-muted">{{ Str::limit($course->description, 120) }}</small>
                </div>
                <span class="badge badge-{{ $course->status }}">
                    {{ ucfirst(str_replace('_', ' ', $course->status ?? 'opened')) }}
                </span>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Email</th>
                            <th>Joined At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($course->users as $student)
                            <tr>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ optional($student->pivot)->created_at?->format('Y-m-d') ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">No students enrolled yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="admin-card">
            <p class="text-center mb-0">You have no courses yet.</p>
        </div>
    @endforelse
    
    <!-- Pagination controls: show numeric pages so teacher can navigate between courses -->
    <div class="d-flex justify-content-center mt-4">
        <nav aria-label="Course pagination">
            {{ $courses->links('vendor.pagination.no-arrows') }}
        </nav>
    </div>
</div>
@endsection
