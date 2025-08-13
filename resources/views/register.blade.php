<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
       a {
            text-decoration: none;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Register</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">{{ implode('', $errors->all(':message')) }}</div>
    @endif

    {{-- form submit করলে requested data  গুলো action="{{ route('register') }}" url/route এ যাবে। web.php ফাইলে এই name('register') url/route তৈরী করতে হবে। --}}
    {{-- AuthController.php ফাইলে requested data  গুলো receive করে database এর users table এ save করার জন্য প্রয়োজনীয় code লিখতে হবে। register() method এ প্রয়োজনীয় code লেখা আছে।--}}
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button class="btn btn-primary">Register</button>
        <a href="{{ route('login-form') }}" class="btn btn-link" style="text-decoration:none;">Login</a>
        <a href="{{ route('dashboard') }}" class="btn btn-link" style="text-decoration:none; color:red">Try to access Dashboard</a>
    </form>
</div>
</body>
</html>
