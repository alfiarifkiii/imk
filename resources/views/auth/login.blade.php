<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - BMP Cimacan</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5e9c8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 36px 40px;
            width: 340px;
            border: 1px solid #e0c98a;
        }
        .logo {
            text-align: center;
            margin-bottom: 24px;
        }
        .logo-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 4px;
        }
        .logo-icon {
            width: 38px; height: 38px;
            background: #f5a623;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .logo-title { font-size: 20px; font-weight: 600; color: #2c2c2a; }
        .field { margin-bottom: 14px; }
        .field label { display: block; font-size: 12px; color: #888; margin-bottom: 5px; }
        .field input {
            width: 100%; padding: 10px 12px;
            border: 1px solid #ddd; border-radius: 8px;
            font-size: 13px; color: #333; background: #fafafa;
        }
        .field input:focus { outline: none; border-color: #f5a623; }
        .remember {
            display: flex; align-items: center; gap: 6px;
            font-size: 12px; color: #888; margin-bottom: 16px;
        }
        .remember input { accent-color: #f5a623; }
        .btn-login {
            width: 100%; padding: 12px;
            background: #f5a623; color: #fff;
            border: none; border-radius: 8px;
            font-size: 15px; font-weight: 600;
            cursor: pointer; letter-spacing: 0.05em;
        }
        .btn-login:hover { background: #e09810; }
        .alert-error {
            background: #fdecea; color: #c0392b;
            border-radius: 7px; padding: 8px 12px;
            font-size: 12px; margin-bottom: 14px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">
            <div class="logo-wrap">
                <div class="logo-icon">🍜</div>
                <span class="logo-title">BMP Cimacan</span>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="field">
                <label>username</label>
                <input type="text" name="username" placeholder="Masukan Username"
                       value="{{ old('username') }}" required autofocus />
            </div>
            <div class="field">
                <label>password</label>
                <input type="password" name="password" placeholder="Masukan Password" required />
            </div>
            <label class="remember">
                <input type="checkbox" name="remember" /> Ingat saya
            </label>
            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>
</body>
</html>