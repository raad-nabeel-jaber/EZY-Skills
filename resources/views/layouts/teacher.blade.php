<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/adminstyle.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <!-- Top Header -->
    <div class="top-header">
        <div class="header-left">
            <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
            <div class="logo">Teacher Dashboard</div>
        </div>
        <div class="header-right">
            <div class="user-profile">
                @auth
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name,0,2)) }}</div>
                    <span>{{ auth()->user()->name }}</span>
                    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary" style="margin-left:12px;">Home</a>
                @else
                    <div class="user-avatar">--</div>
                    <a href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-menu">
            <div class="menu-section">Teacher Menu</div>
            <a class="{{ request()->routeIs('teacher.dashboard') ? 'menu-item active' : 'menu-item' }}" href="{{ route('teacher.dashboard') }}">
                <span class="menu-item-icon">📊</span>
                <span>Teacher Courses</span>
            </a>
            <a class="{{ request()->routeIs('teacher.students') ? 'menu-item active' : 'menu-item' }}" href="{{ route('teacher.students') }}">
                <span class="menu-item-icon">👥</span>
                <span>My Students</span>
            </a>
            <a class="{{ request()->routeIs('teacher.notifications') ? 'menu-item active' : 'menu-item' }}" href="{{ route('teacher.notifications') }}">
                <span class="menu-item-icon">🔔</span>
                <span>Notifications</span>
                <span id="notificationBadge" class="badge bg-danger ms-auto" style="display:none;">0</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        @yield('content')
    </div>

    <script src="{{ asset('assets/admin/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-F7a1JpN96CBvs1+qsSVqS+8CA0nVddOZXS6jttuPAoBs+K6TfGsDz3jAC5vlaQt1" crossorigin="anonymous"></script>
    @yield('script')
    <script>
    const notificationBadge = document.getElementById('notificationBadge');
    let lastCount = 0;

    function fetchNotificationCount() {
        fetch('{{ route('teacher.notifications') }}?json=1', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            const count = data.notifications?.length || 0;
            if (notificationBadge) {
                if (count > 0) {
                    notificationBadge.textContent = count;
                    notificationBadge.style.display = '';
                } else {
                    notificationBadge.style.display = 'none';
                }
            }
            if (count > lastCount && data.notifications[0]) {
                showToast(data.notifications[0]);
            }
            lastCount = count;
        })
        .catch(err => console.error('Count fetch error:', err));
    }

    function showToast(notification) {
        const toast = document.createElement('div');
        toast.className = 'alert alert-info alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3';
        toast.style.zIndex = '9999';
        toast.style.minWidth = '300px';
        toast.innerHTML = `
            <strong>New Enrollment!</strong><br>
            ${notification.user_name} enrolled in ${notification.course_name}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.remove();
        }, 8000);
    }

    setInterval(fetchNotificationCount, 5000);
    fetchNotificationCount();
    </script>
</body>
</html>
