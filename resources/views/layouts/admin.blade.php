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
            <div class="logo">Dashboard </div>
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
            <div class="menu-section">Main Menu</div>
            <a class="{{ request()->routeIs('user') ? 'menu-item active' : 'menu-item' }}" href="{{ route('user') }}">
                <span class="menu-item-icon">👤</span>
                <span>Users</span>
            </a>
            <a class="{{ request()->routeIs('course') ? 'menu-item active' : 'menu-item' }}" href="{{ route('course') }}">
                <span class="menu-item-icon">📚</span>
                <span>Courses</span>
            </a>
            <a class="{{ request()->routeIs('price.dashboard') ? 'menu-item active' : 'menu-item' }}" href="{{ route('price.dashboard') }}">
                <span class="menu-item-icon">💲</span>
                <span>Pricing</span>
            </a>
            <a class="{{ request()->routeIs('contacts.index') ? 'menu-item active' : 'menu-item' }}" href="{{ route('contacts.index') }}">
                <span class="menu-item-icon">✉️</span>
                <span>Contacts</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        @yield('content')
    </div>

    <script src="{{ asset('assets/admin/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    @yield('script')
</body>
</html>