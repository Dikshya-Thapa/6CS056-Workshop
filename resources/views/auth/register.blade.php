<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

    <div class="auth-container">
        <h1>Create Account</h1>
        <p>Register to manage courses and students.</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <label>Full Name</label>
            <input type="text" name="name"
                   value="{{ old('name') }}" required>

            <label>Email Address</label>
            <input type="email" name="email"
                   value="{{ old('email') }}" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Confirm Password</label>
            <input type="password"
                   name="password_confirmation" required>

            <button type="submit">Register</button>
        </form>

        <p>
            Already have an account?
            <a href="{{ route('login') }}">Login</a>
        </p>
    </div>

</body>
</html>