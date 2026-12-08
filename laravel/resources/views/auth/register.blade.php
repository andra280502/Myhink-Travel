<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Myhink Travel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 28px 16px; background: radial-gradient(circle at 10% 15%, #e0f2fe 0%, transparent 40%), radial-gradient(circle at 90% 85%, #e0f2fe 0%, transparent 40%), #f8fafc; }
        .badge { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px; background: #fff; border: 1px solid #e2e8f0; font-size: 12px; color: #475569; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); }
        .dot { width: 7px; height: 7px; border-radius: 50%; background: #0ea5e9; }
        .card { width: 100%; max-width: 420px; background: #fff; padding: 32px; border-radius: 16px; box-shadow: 0 12px 32px rgba(15, 23, 42, 0.07); }
        .brand { display: flex; align-items: center; justify-content: center; gap: 8px; font-weight: 700; font-size: 16px; margin-bottom: 14px; }
        .brand-icon { width: 28px; height: 28px; border-radius: 8px; background: #0ea5e9; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px; }
        h1 { font-size: 24px; font-weight: 800; text-align: center; margin-bottom: 4px; }
        .sub { font-size: 13px; color: #64748b; text-align: center; margin-bottom: 22px; }
        label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        input { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; margin-bottom: 14px; outline: none; }
        input:focus { border-color: #0ea5e9; }
        button { width: 100%; padding: 11px; border: 0; border-radius: 8px; background: #0ea5e9; color: #fff; font-size: 15px; font-weight: 600; cursor: pointer; margin-top: 4px; }
        button:hover { background: #0284c7; }
        .login-link { text-align: center; font-size: 13px; color: #64748b; margin-top: 16px; }
        .login-link a { color: #0ea5e9; text-decoration: none; font-weight: 600; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px 12px; border-radius: 8px; font-size: 13px; margin-bottom: 14px; }
    </style>
</head>
<body>
    <div class="badge"><span class="dot"></span> Secured with industry-standard encryption</div>
    <div class="card">
        <div class="brand">
            <span class="brand-icon">M</span>
            <span>Myhink Travel</span>
        </div>
        <h1>Create an Account</h1>
        <p class="sub">Start planning your next getaway today</p>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <label for="name">Full Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="John Doe" required autofocus>

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" required>

            <label for="phone">Phone Number</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="+62 812-0000-0000">

            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Min. 6 characters" required>

            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Repeat password" required>

            <button type="submit">Register</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="{{ route('login') }}">Log In</a>
        </div>
    </div>
</body>
</html>
