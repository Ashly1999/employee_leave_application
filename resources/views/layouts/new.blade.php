<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'User Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #f8f9fa;
            padding: 20px;
        }

        .sidebar a {
            display: block;
            margin: 10px 0;
            text-decoration: none;
            color: #333;
        }

        .sidebar a.text-red {
            color: red;
        }

        .profile-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
        }

        .content {
            flex-grow: 1;
            padding: 20px;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }
    </style>
</head>

<body class="bg-light">
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="profile-container">
                <img src="{{ asset('image/profile.jpg') }}" class="profile-img" alt="Profile Image">
                <h5 class="mt-2">{{ auth()->user()->first_name }}</h5>
            </div>

            <a href="{{ route('department.view') }}">Department</a>
            <a href="{{route('leave.view')}}" class="text-red">Leave Type</a>
            <a href="{{route('employee.create')}}">Employees</a>
            <a href="#">Leave Management</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger w-100 mt-3">Logout</button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="content">
            <h2 class="text-primary">Welcome, {{ auth()->user()->first_name }}</h2>
            <hr>

            <div class="table-responsive mt-4">
                @yield('content') <!-- Child pages content will appear here -->
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>