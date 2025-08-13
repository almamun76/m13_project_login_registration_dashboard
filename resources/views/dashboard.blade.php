<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-text text-white">Welcome, {{ $user->name }}</span>
        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
    </div>
</nav>
<div class="container mt-4">
    <h1>Dashboard</h1>
    <p>This page is visible only after login.</p>
    <p><a href="{{ route('login-form') }}" class="btn btn-link" style="text-decoration:none; color:red">Try to access Login page</a></p>
    <p><a href="{{ route('register-form') }}" class="btn btn-link" style="text-decoration:none; color:red">Try to access Registration page</a></p>
</div>
</body>
</html>
