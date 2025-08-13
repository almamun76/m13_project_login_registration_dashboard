<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Login</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">{{ implode('', $errors->all(':message')) }}</div>
    @endif

    {{-- form submit করলে requested data  গুলো action="{{ route('login') }}" url/route এ যাবে। web.php ফাইলে এই name('login') url/route তৈরী করতে হবে। --}}
    {{-- AuthController.php ফাইলে requested data  গুলো receive করে authentication এর পর user কে login করানোর জন্য প্রয়োজনীয় code লিখতে হবে। login() method এ প্রয়োজনীয় code লেখা আছে। --}}
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary">Login</button>
        <a href="{{ route('register-form') }}" class="btn btn-link" style="text-decoration:none;">Register</a>
        <a href="{{ route('dashboard') }}" class="btn btn-link" style="text-decoration:none; color:red;">Try to access Dashboard</a>
    </form>
</div>
</body>
</html>
