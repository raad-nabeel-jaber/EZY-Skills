@extends('layouts.teacher')

@section('title', 'Teacher Notifications')

@section('content')
<div class="content-header">
    <h2 class="page-title">Notifications</h2>
    <p class="text-muted">Review latest enrollment alerts and remove the ones you no longer need.</p>
</div>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div class="card">
    <div class="card-body">
        @if ($notifications->isEmpty())
            <div class="empty-state text-center">
                <p class="text-muted mb-0">No notifications yet.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Message</th>
                            <th>User</th>
                            <th>Course</th>
                            <th>Received At</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($notifications as $notification)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ data_get($notification->data, 'message', 'New notification') }}</td>
                                <td>{{ data_get($notification->data, 'user_name', 'Unknown') }}</td>
                                <td>{{ data_get($notification->data, 'course_name', 'Course') }}</td>
                                <td>{{ $notification->created_at->diffForHumans() }}</td>
                                <td>
                                    <form action="{{ route('teacher.notifications.destroy', $notification->id) }}" method="POST" onsubmit="return confirm('Delete this notification?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

@section('script')
<script>
const notificationsTable = document.querySelector('table tbody');
const csrfToken = '{{ csrf_token() }}';

function fetchNotifications() {
    fetch('{{ route('teacher.notifications') }}?json=1', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.notifications && notificationsTable) {
            renderNotifications(data.notifications);
        }
    })
    .catch(err => console.error('Fetch error:', err));
}

function renderNotifications(notifications) {
    if (!notifications.length) {
        notificationsTable.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No notifications yet.</td></tr>';
        return;
    }

    notificationsTable.innerHTML = notifications.map((n, i) => `
        <tr>
            <td>${i + 1}</td>
            <td>${n.message || 'New notification'}</td>
            <td>${n.user_name || 'Unknown'}</td>
            <td>${n.course_name || 'Course'}</td>
            <td>${n.created_at}</td>
            <td>
                <form action="/dashboard/teacher/notifications/${n.id}" method="POST" onsubmit="return confirm('Delete this notification?');">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </td>
        </tr>
    `).join('');
}

setInterval(fetchNotifications, 5000);
</script>
@endsection
