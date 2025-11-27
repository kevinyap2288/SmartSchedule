<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Smart Scheduler')</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding-top: 30px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        .sidebar h4 {
            font-weight: 600;
            text-align: center;
            margin-bottom: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            display: block;
            transition: all 0.3s ease;
            border-radius: 8px;
            margin: 5px 10px;
        }
        .sidebar a:hover {
            background-color: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }
        .sidebar a i {
            margin-right: 10px;
        }
        .navbar {
            margin-left: 280px;
            background: linear-gradient(135deg, #ffffff, #e9ecef);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 20px;
        }
        .navbar-brand {
            font-weight: 600;
            color: #007bff !important;
        }
        .main-content {
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .btn-primary {
            background: linear-gradient(135deg, #007bff, #0056b3);
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #0056b3, #004085);
            transform: scale(1.05);
        }
        .btn-success {
            background: linear-gradient(135deg, #28a745, #1e7e34);
            border: none;
        }
        .table {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .footer {
            margin-left: 280px;
            background: #343a40;
            color: white;
            text-align: center;
            padding: 20px;
        }
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content, .navbar, .footer { margin-left: 0; }
            .navbar-toggler { display: block; }
        }
        .content-section h1 {
            color: #007bff;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #007bff;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- Header/Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}"><i class="fas fa-calendar-alt"></i> Smart Scheduler</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <div class="avatar">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}</div>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-user"></i> Profile</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link"><i class="fas fa-sign-out-alt"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar/Menu -->
    <div class="sidebar">
        <h4><i class="fas fa-bars"></i> Menu</h4>
        <a href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="{{ route('scheduling') }}"><i class="fas fa-clock"></i> Scheduling & Recommendations</a>
        <a href="{{ route('posts.index') }}"><i class="fas fa-newspaper"></i> Posts Management</a>
        <a href="{{ route('campaigns') }}"><i class="fas fa-bullhorn"></i> Campaigns & Analysis</a>
        <a href="{{ route('analytics') }}"><i class="fas fa-chart-bar"></i> Analytics & Insights</a>
        <a href="{{ route('financial') }}"><i class="fas fa-chart-line"></i> Financial Reports</a>
        <a href="{{ route('projects.index') }}"><i class="fas fa-folder"></i> Projects & Tasks</a>
        <a href="{{ route('teams') }}"><i class="fas fa-users"></i> Teams & Collaboration</a>
        <a href="{{ route('notifications') }}"><i class="fas fa-bell"></i> Notifications & Reminders</a>
        <a href="{{ route('chatbot.index') }}"><i class="fas fa-robot"></i> Chatbot AI</a>
        <a href="{{ route('settings') }}"><i class="fas fa-cog"></i> Settings</a>
        {{-- Debug: {{ Auth::user()->role ?? 'No user' }} --}}
        @if(Auth::user() && Auth::user()->role === 'admin')
            <a href="{{ route('admin.users') }}"><i class="fas fa-user-shield"></i> Data User</a>
        @endif
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; {{ date('Y') }} Smart Scheduler. All rights reserved. | Powered by Laravel</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script>
        // Tambahkan JS jika diperlukan, misalnya untuk toggle sidebar di mobile
    </script>
</body>
</html>
