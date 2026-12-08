<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Myhink Travel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; background: #fff; min-height: 100vh; display: flex; }
        .split { display: flex; width: 100%; min-height: 100vh; }

        /* Left Hero */
        .left { flex: 1; position: relative; padding: 36px 44px; display: flex; flex-direction: column; justify-content: space-between; color: #fff; background: linear-gradient(180deg, rgba(15, 23, 42, 0.35) 0%, rgba(15, 23, 42, 0.75) 100%), url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 18px; color: #fff; text-decoration: none; }
        .brand-icon { width: 32px; height: 32px; border-radius: 8px; background: #0ea5e9; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .left-text { max-width: 440px; }
        .left-text h2 { font-size: 32px; font-weight: 800; line-height: 1.2; margin-bottom: 12px; }
        .left-text p { font-size: 14px; color: rgba(255,255,255,0.85); line-height: 1.6; }

        /* Right Form */
        .right { flex: 1; display: flex; flex-direction: column; justify-content: space-between; padding: 32px 48px; background: #fff; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: #64748b; }
        .top-bar a { color: #0f172a; text-decoration: none; font-weight: 500; }
        .top-bar a.link-blue { color: #0ea5e9; font-weight: 600; }

        .form-box { width: 100%; max-width: 380px; margin: auto; }
        .form-box h1 { font-size: 28px; font-weight: 800; margin-bottom: 6px; }
        .form-box .sub { font-size: 14px; color: #64748b; margin-bottom: 24px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #334155; }
        input[type="email"], input[type="password"] { width: 100%; padding: 11px 14px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; font-size: 14px; margin-bottom: 16px; outline: none; }
        input[type="email"]:focus, input[type="password"]:focus { border-color: #0ea5e9; background: #fff; }
        .row-opt { display: flex; justify-content: space-between; align-items: center; font-size: 13px; margin-bottom: 22px; }
        .row-opt label { display: flex; align-items: center; gap: 8px; margin: 0; font-weight: 500; color: #475569; cursor: pointer; }
        .row-opt a { color: #0ea5e9; text-decoration: none; font-weight: 600; }
        button { width: 100%; padding: 12px; border: 0; border-radius: 8px; background: #0ea5e9; color: #fff; font-size: 15px; font-weight: 600; cursor: pointer; }
        button:hover { background: #0284c7; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px 12px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }

        .bottom-bar { display: flex; justify-content: space-between; font-size: 12px; color: #94a3b8; }
        .bottom-bar a { color: #94a3b8; text-decoration: none; margin-left: 14px; }
        @media (max-width: 820px) { .left { display: none; } .right { padding: 24px; } }
    </style>
</head>
<body>
    <div class="split">
        <div class="left">
            <a href="{{ url('/') }}" class="brand">
                <span class="brand-icon">M</span>
                <span>Myhink Travel</span>
            </a>
            <div class="left-text">
                <h2>Streamline your journeys, elevate your stays.</h2>
                <p>Managing corporate travel and premium retreats in over 120 countries, curated for modern design-driven teams.</p>
            </div>
        </div>

        <div class="right">
            <div class="top-bar">
                <a href="{{ url('/') }}">&larr; Back to website</a>
                <span>New here? <a href="{{ route('register') }}" class="link-blue">Create an account</a></span>
            </div>

            <div class="form-box">
                <h1>Welcome Back</h1>
                <p class="sub">Masukkan email dan password Anda untuk melanjutkan.</p>

                @if(session('error'))
                    <div class="error">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="name@company.com" required autofocus>

                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Enter your password" required>

                    <div class="row-opt">
                        <label><input type="checkbox" name="remember"> Keep me signed in</label>
                        <a href="#">Forgot Password?</a>
                    </div>

                    <button type="submit">Sign In</button>
                </form>
            </div>

            <div class="bottom-bar">
                <span>&copy; {{ date('Y') }} Myhink Travel Inc.</span>
                <div><a href="#">Privacy</a><a href="#">Terms</a></div>
            </div>
        </div>
    </div>
</body>
</html>
