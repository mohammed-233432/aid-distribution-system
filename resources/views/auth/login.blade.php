<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>دخول — توزيع المساعدات</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Cairo', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: linear-gradient(160deg, #ecfdf5 0%, #f8fafc 50%, #e0f2fe 100%);
        }
        .login-wrap {
            width: 100%;
            max-width: 20rem; /* 320px — بطاقة صغيرة */
        }
        @keyframes loginIn {
            from { opacity: 0; transform: translateY(14px) scale(.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .login-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(5, 150, 105, 0.08), 0 1px 3px rgba(0,0,0,.06);
            border: 1px solid rgba(255,255,255,.9);
            padding: 1.5rem 1.35rem;
            animation: loginIn 0.5s cubic-bezier(.16,.84,.44,1) both;
        }
        @media (prefers-reduced-motion: reduce) {
            .login-card { animation: none; }
        }
        .login-logo {
            width: 2.5rem;
            height: 2.5rem;
            margin: 0 auto 0.65rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #059669;
            color: #fff;
            border-radius: 0.65rem;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.35);
        }
        .login-logo svg { width: 1.25rem; height: 1.25rem; }
        .login-title {
            text-align: center;
            font-size: 1.05rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.3;
        }
        .login-sub {
            text-align: center;
            font-size: 0.7rem;
            color: #64748b;
            margin-top: 0.2rem;
            margin-bottom: 1.1rem;
        }
        .alert-error {
            font-size: 0.75rem;
            color: #b91c1c;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 0.5rem;
            padding: 0.5rem 0.65rem;
            margin-bottom: 0.75rem;
        }
        .field { margin-bottom: 0.75rem; }
        .field label {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.3rem;
        }
        .field input {
            width: 100%;
            font-family: inherit;
            font-size: 0.8rem;
            padding: 0.5rem 0.65rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            background: #f8fafc;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        .field input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
            background: #fff;
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.7rem;
            color: #64748b;
            margin-bottom: 0.85rem;
            cursor: pointer;
        }
        .remember input { width: auto; }
        .btn-login {
            width: 100%;
            font-family: inherit;
            font-size: 0.85rem;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(135deg, #10b981, #047857);
            border: none;
            border-radius: 0.5rem;
            padding: 0.55rem;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.3);
            transition: transform .15s ease, box-shadow .15s ease, filter .15s ease;
        }
        .btn-login:hover { filter: brightness(1.06); transform: translateY(-1px); box-shadow: 0 6px 16px rgba(5,150,105,.4); }
        .btn-login:active { transform: translateY(0); }
        .login-foot {
            text-align: center;
            font-size: 0.65rem;
            color: #94a3b8;
            margin-top: 0.85rem;
        }
        .demo-hint {
            margin-top: 0.65rem;
            text-align: center;
            font-size: 0.65rem;
            color: #94a3b8;
        }
        .demo-hint summary {
            cursor: pointer;
            list-style: none;
        }
        .demo-hint summary::-webkit-details-marker { display: none; }
        .demo-hint[open] summary { margin-bottom: 0.35rem; }
        .demo-hint code {
            font-size: 0.6rem;
            color: #059669;
            background: #ecfdf5;
            padding: 0.1rem 0.25rem;
            border-radius: 0.2rem;
        }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="login-card">
            <div class="login-logo" aria-hidden="true">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <h1 class="login-title">توزيع المساعدات</h1>
            <p class="login-sub">إدارة المخازن والعائلات</p>

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="field">
                    <label for="email">البريد</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           placeholder="name@example.com" required autofocus>
                </div>
                <div class="field">
                    <label for="password">كلمة المرور</label>
                    <input id="password" type="password" name="password"
                           placeholder="••••••••" required>
                </div>
                <label class="remember">
                    <input type="checkbox" name="remember">
                    تذكّرني
                </label>
                <button type="submit" class="btn-login">دخول</button>
            </form>
        </div>

        @if (app()->environment('local'))
            <details class="demo-hint">
                <summary>حساب تجريبي</summary>
                mohammed@example.com — <code>password</code>
            </details>
        @endif

        <p class="login-foot">© {{ date('Y') }} نظام توزيع المساعدات</p>
    </div>
</body>
</html>
