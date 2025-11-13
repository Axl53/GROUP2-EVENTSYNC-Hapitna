<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'EventSync Management System') }}</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- FullCalendar --}}
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css" rel="stylesheet">

    {{-- Font Awesome for Icons --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            min-height: 100vh;
            background: #111827; /* deep navy */
            color: #fff;
            width: 250px;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 25px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar h4 {
            font-weight: 600;
            font-size: 1.1rem;
            text-align: center;
            margin-bottom: 25px;
            letter-spacing: 0.5px;
        }

        .sidebar nav a {
            display: flex;
            align-items: center;
            color: #d1d5db;
            text-decoration: none;
            padding: 12px 22px;
            transition: 0.2s;
            border-radius: 8px;
            margin: 4px 12px;
            font-size: 0.95rem;
        }

        .sidebar nav a:hover,
        .sidebar nav a.active {
            background-color: #1f2937;
            color: #fff;
        }

        .sidebar nav i {
            margin-right: 12px;
            font-size: 1rem;
        }

        .logout {
            background: #dc2626;
            color: white !important;
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            margin: 20px 16px;
            transition: 0.2s;
        }

        .logout:hover {
            background: #b91c1c;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 30px;
            background-color: #f9fafb;
            min-height: 100vh;
        }

        .navbar-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .navbar-top h1 {
            font-weight: 600;
            color: #1e293b;
            font-size: 1.5rem;
        }

        .navbar-top .profile-icon {
            width: 38px;
            height: 38px;
            background: #e5e7eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .navbar-top .profile-icon i {
            color: #374151;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>

    {{-- Sidebar --}}
    <div class="sidebar">
        <div>
            <h4>EventSync Management</h4>
            <nav>
                <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>
                <a href="{{ route('events.index') }}" class="{{ request()->is('events*') ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar"></i> Events
                </a>
                <a href="{{ route('categories.index') }}" class="{{ request()->is('categories*') ? 'active' : '' }}">
                    <i class="fa-solid fa-folder-open"></i> Categories
                </a>
                <a href="{{ route('departments.index') }}" class="{{ request()->is('departments*') ? 'active' : '' }}">
                    <i class="fa-solid fa-building"></i> Departments
                </a>
                <a href="{{ route('schedules.index') }}" class="{{ request()->is('schedules*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clock"></i> Schedules
                </a>
                <a href="{{ route('admins.index') }}" class="{{ request()->is('admins*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-shield"></i> Admins
                </a>
            </nav>
        </div>

        @if(auth('admin')->check())
            <a href="{{ route('logout') }}" class="logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fa-solid fa-right-from-bracket me-2"></i> Log Out
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        @else
            <a href="{{ route('admin.login') }}" class="logout" style="background: #2563eb; text-decoration: none;">
                <i class="fa-solid fa-right-to-bracket me-2"></i> Admin Login
            </a>
        @endif
    </div>

    {{-- Main Content --}}
    <div class="main-content">
        <div class="navbar-top">
            <h1>@yield('title', 'Dashboard')</h1>
            <div class="profile-icon">
                <i class="fa-solid fa-user"></i>
            </div>
        </div>

        @yield('content')
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.js"></script>
    @stack('scripts')

</body>
</html>
