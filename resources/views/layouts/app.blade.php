<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="ms-auto d-flex flex-column align-items-end">
        @auth
        <span class="mb-2">Hello, {{ auth()->user()->name }}</span>

        <!-- Role-based menu -->
        @if(auth()->user()->role == '1')
        <a href="" class="btn btn-primary btn-sm mb-1">Admin Dashboard</a>
        <a href="" class="btn btn-secondary btn-sm mb-1">Settings</a>
        @elseif(auth()->user()->role == '2')
        <a href="" class="btn btn-primary btn-sm mb-1">User Dashboard</a>
        <a href="" class="btn btn-secondary btn-sm mb-1">Profile</a>
        @endif

        <!-- Logout Form -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
        </form>
        @endauth
    </div>

    <div class="container mt-4">
        @yield('content')
    </div>
</body>

</html>