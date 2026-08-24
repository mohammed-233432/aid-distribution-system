<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>دخول — توزيع المساعدات</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
            height: 100%;
        }

        body {
            margin: 0;
            font-family: 'Cairo', sans-serif;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 1.5rem;
            background: radial-gradient(circle at top right, rgba(16, 185, 129, 0.16), transparent 22%),
                radial-gradient(circle at bottom left, rgba(14, 165, 233, 0.12), transparent 22%),
                linear-gradient(180deg, #eefaf7 0%, #f8fcff 100%);
        }

        .login-wrap {
            width: 100%;
            max-width: 23.5rem;
            position: relative;
            margin: auto;
        }

        .login-wrap::before,
        .login-wrap::after {
            content: '';
            position: absolute;
            border-radius: 999px;
            filter: blur(40px);
            pointer-events: none;
            opacity: 0.7;
        }

        .login-wrap::before {
            top: -2.75rem;
            right: -2.25rem;
            width: 10rem;
            height: 10rem;
            background: rgba(16, 185, 129, 0.24);
        }

        .login-wrap::after {
            bottom: -2.5rem;
            left: -2.5rem;
            width: 12rem;
            height: 12rem;
            background: rgba(14, 165, 233, 0.18);
        }

        .login-card {
            position: relative;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 1.65rem;
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 26px 60px rgba(15, 23, 42, 0.12);
            padding: 1.6rem 1.75rem;
            animation: popIn .72s ease-out;
        }

        .login-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top left, rgba(16, 185, 129, 0.08), transparent 30%),
                radial-gradient(circle at bottom right, rgba(14, 165, 233, 0.08), transparent 32%);
            pointer-events: none;
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: translateY(18px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .login-logo {
            width: 3rem;
            height: 3rem;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            box-shadow: 0 18px 40px rgba(16, 185, 129, 0.18);
            position: relative;
            z-index: 1;
        }

        .login-logo svg {
            width: 1.35rem;
            height: 1.35rem;
        }

        .login-title {
            margin: 0;
            text-align: center;
            font-size: 1.65rem;
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.03em;
            color: #0f172a;
        }

        .login-sub {
            margin: 0.7rem auto 1.4rem;
            max-width: 20rem;
            text-align: center;
            font-size: 0.92rem;
            color: #0f172a;
            line-height: 1.65;
        }

        .alert-error {
            font-size: 0.85rem;
            color: #b91c1c;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 0.9rem;
            padding: 0.95rem 1rem;
            margin-bottom: 1rem;
        }

        .field {
            margin-bottom: 1.05rem;
        }

        .field label {
            display: block;
            margin-bottom: 0.45rem;
            font-size: 0.9rem;
            font-weight: 700;
            color: #0f172a;
        }

        .field input {
            width: 100%;
            font-family: inherit;
            font-size: 0.95rem;
            padding: 0.88rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.95rem;
            background: #fff;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .field input:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.12);
            transform: translateY(-1px);
        }

        .password-field {
            position: relative;
        }

        .password-field input {
            padding-left: 3.5rem;
        }

        .password-field button {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.1rem;
            height: 2.1rem;
            border: none;
            background: transparent;
            color: #0f172a;
            cursor: pointer;
            padding: 0;
            line-height: 1;
        }

        .password-field button:hover {
            color: #059669;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.92rem;
            color: #0f172a;
            margin-bottom: 1.35rem;
            cursor: pointer;
        }

        .remember input {
            width: auto;
            accent-color: #10b981;
        }

        .btn-login {
            width: 100%;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #059669, #10b981);
            border: none;
            border-radius: 1rem;
            padding: 0.95rem 1rem;
            cursor: pointer;
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.18);
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            background: linear-gradient(135deg, #047857, #059669);
            box-shadow: 0 24px 50px rgba(16, 185, 129, 0.22);
        }

        .login-foot {
            margin-top: 1.4rem;
            text-align: center;
            font-size: 0.82rem;
            color: #0f172a;
        }

        .demo-hint {
            margin-top: 1rem;
            text-align: center;
            font-size: 0.85rem;
            color: #0f172a;
        }

        .demo-hint summary {
            cursor: pointer;
            list-style: none;
            font-weight: 700;
            color: #0f172a;
        }

        .demo-hint summary::-webkit-details-marker {
            display: none;
        }

        .demo-hint[open] summary {
            margin-bottom: 0.5rem;
        }

        .demo-hint code {
            font-size: 0.85rem;
            color: #059669;
            background: #ecfdf5;
            padding: 0.18rem 0.35rem;
            border-radius: 0.35rem;
        }

        @media (max-width: 520px) {
            .login-card {
                padding: 1.6rem;
                border-radius: 1.4rem;
            }

            .login-title {
                font-size: 1.6rem;
            }

            .login-sub {
                font-size: 0.92rem;
            }
        }

        /* Keep the public entry point visually aligned with the application shell. */
        .login-logo,
        .btn-login {
            background: #0f766e;
        }

        .field input:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 4px rgba(15, 118, 110, .14);
        }

        .btn-login {
            min-height: 3rem;
            border-radius: .8rem;
        }

        .btn-login:hover,
        .btn-login:focus-visible {
            background: #0b5d56;
        }

        .btn-login { transition: transform .18s ease, background-color .18s ease, box-shadow .18s ease; }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 10px 20px rgba(15, 118, 110, .22); }
        .btn-login:active { transform: scale(.98); }
        form.is-submitting .btn-login { opacity: .8; pointer-events: none; }
        form.is-submitting .btn-login::after {
            content: ''; display: inline-block; width: .9rem; height: .9rem; margin-right: .45rem;
            border: 2px solid #fff; border-left-color: transparent; border-radius: 50%; animation: login-spin .7s linear infinite;
        }
        @keyframes login-spin { to { transform: rotate(360deg); } }

        @media (max-width: 380px) {
            body { padding: 1rem; }
            .login-card { padding: 1.25rem; }
            .login-logo { width: 3rem; height: 3rem; }
        }

        /* Unified entry screen for the Awn workspace. */
        body {
            min-width: 320px;
            padding: clamp(1rem, 4vw, 2rem);
            background:
                radial-gradient(circle at 88% 8%, rgba(11,128,105,.16), transparent 24rem),
                radial-gradient(circle at 8% 92%, rgba(68,163,137,.11), transparent 22rem),
                linear-gradient(145deg, #eef6f3, #f9fbfa 52%, #edf4f1);
            font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', Tahoma, Arial, sans-serif;
        }
        .login-wrap { max-width: 27rem; }
        .login-wrap::before, .login-wrap::after { opacity: .45; }
        .login-card {
            padding: clamp(1.35rem, 5vw, 2.15rem);
            border: 1px solid #d5e4de;
            border-radius: 1.4rem;
            background: rgba(255,255,255,.94);
            box-shadow: 0 24px 65px rgba(13,54,43,.13);
            backdrop-filter: blur(18px);
        }
        .login-card::before { background: linear-gradient(90deg, #0b8069, #66c9b0) top / 100% 4px no-repeat; }
        .login-logo { width: 3.35rem; height: 3.35rem; margin-bottom: .7rem; border-radius: .95rem; background: linear-gradient(135deg, #13977b, #086653); box-shadow: 0 12px 28px rgba(11,128,105,.22); }
        .login-eyebrow { position: relative; z-index: 1; display: block; margin-bottom: .45rem; color: #0b8069; font-size: .72rem; font-weight: 800; text-align: center; }
        .login-title { color: #17372e; font-size: clamp(1.35rem, 5vw, 1.65rem); font-weight: 800; letter-spacing: 0; }
        .login-sub { margin-bottom: 1.5rem; color: #627970; font-size: .82rem; }
        .field label { color: #31594d; font-size: .78rem; }
        .field input { min-height: 3.15rem; padding: .68rem .85rem; border-color: #c5d8d0; border-radius: .75rem; color: #17372e; }
        .field input:focus { border-color: #0b8069; box-shadow: 0 0 0 3px rgba(11,128,105,.11); transform: none; }
        .remember { color: #526d64; font-size: .8rem; }
        .btn-login { min-height: 3.15rem; border-radius: .75rem; background: linear-gradient(135deg, #0d8d73, #0b8069); box-shadow: 0 9px 22px rgba(11,128,105,.18); }
        .login-foot, .demo-hint { color: #6e837b; }
        .demo-hint { padding: .65rem; border: 1px solid #d9e7e1; border-radius: .7rem; background: rgba(255,255,255,.72); }
        @media (max-width: 430px) {
            body { align-items: flex-start; padding-top: max(1rem, env(safe-area-inset-top)); }
            .login-card { border-radius: 1.1rem; }
            .field input { font-size: 16px; }
        }

        /* Split layout: decorative illustration panel alongside the login card on wider screens. */
        .login-shell {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 3rem;
            width: 100%;
            max-width: 64rem;
            margin: auto;
        }
        .login-illustration { display: none; }

        @media (min-width: 960px) {
            .login-shell { align-items: stretch; }
            .login-illustration {
                display: flex;
                flex: 1 1 26rem;
                align-items: center;
                justify-content: center;
                position: relative;
                padding: 2rem;
                border-radius: 1.65rem;
                overflow: hidden;
                background: linear-gradient(150deg, #0d3a31 0%, #0b8069 68%, #1fae8f 100%);
                box-shadow: 0 30px 70px rgba(11, 54, 43, .22);
            }
            .login-illustration::before {
                content: '';
                position: absolute;
                inset: -6rem auto auto -4rem;
                width: 16rem; height: 16rem;
                border-radius: 50%;
                border: 2.5rem solid rgba(255,255,255,.05);
            }
            .login-illustration::after {
                content: '';
                position: absolute;
                inset: auto -3rem -5rem auto;
                width: 13rem; height: 13rem;
                border-radius: 50%;
                background: rgba(255,255,255,.05);
            }
            .login-illustration-inner { position: relative; z-index: 1; max-width: 22rem; text-align: center; color: #eafaf3; }
            .login-illustration-inner svg { width: 100%; height: auto; margin-bottom: 1.5rem; filter: drop-shadow(0 18px 30px rgba(0,0,0,.18)); }
            .login-illustration-inner h2 { margin: 0 0 .55rem; font-size: 1.35rem; font-weight: 800; }
            .login-illustration-inner p { margin: 0; font-size: .85rem; line-height: 1.8; color: #c9e9de; }
            .login-wrap { flex: 1 1 23.5rem; margin: 0; }
        }
    </style>
</head>

<body>
    <div class="login-shell">
    <div class="login-wrap">
        <div class="login-card">
            <div class="login-logo" aria-hidden="true">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.5l8 4.5-8 4.5-8-4.5 8-4.5zm0 5.25v6.75m0 0L6.5 13.5m5.5 6.75L17.5 13.5" />
                </svg>
            </div>
            <span class="login-eyebrow">منظومة عون لإدارة المساعدات</span>
            <h1 class="login-title">تسجيل دخول منظومة المساعدات</h1>
            <p class="login-sub">ادخل بياناتك لتبدأ إدارة العائلات، المخزون، والتقارير في واجهة عربية أنيقة وسهلة
                الاستخدام.</p>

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
                <div class="field password-field">
                    <label for="password">كلمة المرور</label>
                    <input id="password" type="password" name="password" required>
                    <button type="button" id="togglePassword" aria-label="إظهار كلمة المرور" aria-pressed="false">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>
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
                admin@aid.local — <code>password</code>
            </details>
        @endif

        <p class="login-foot">© {{ date('Y') }} نظام توزيع المساعدات</p>
    </div>

    <div class="login-illustration" aria-hidden="true">
        <div class="login-illustration-inner">
            <svg viewBox="0 0 240 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                <ellipse cx="120" cy="176" rx="72" ry="10" fill="rgba(0,0,0,.14)"/>
                <path d="M64 96 120 66 176 96 176 152 120 182 64 152Z" fill="rgba(255,255,255,.13)" stroke="rgba(255,255,255,.55)" stroke-width="2"/>
                <path d="M64 96 120 126 176 96" stroke="rgba(255,255,255,.55)" stroke-width="2" fill="none"/>
                <path d="M120 126V182" stroke="rgba(255,255,255,.55)" stroke-width="2"/>
                <path d="M92 81 148 111M148 81 92 111" stroke="rgba(255,255,255,.35)" stroke-width="2"/>
                <path d="M120 100c0-6.6 5.4-12 12-12 5 0 9.3 3 11 7.4C144.7 91 148 95 148 100c0 8-14 16-16 17-2-1-16-9-16-17 0-5 3.3-9 7-10.6 1.7-4.4 6-7.4 11-7.4-6.6 0-12 5.4-12 12Z" fill="#eafaf3" opacity=".92"/>
                <circle cx="42" cy="60" r="9" fill="rgba(255,255,255,.16)" stroke="rgba(255,255,255,.55)" stroke-width="1.5"/>
                <circle cx="198" cy="54" r="7" fill="rgba(255,255,255,.16)" stroke="rgba(255,255,255,.55)" stroke-width="1.5"/>
                <circle cx="204" cy="118" r="6" fill="rgba(255,255,255,.16)" stroke="rgba(255,255,255,.55)" stroke-width="1.5"/>
                <path d="M50 62 90 90M192 58 158 88M198 116 168 128" stroke="rgba(255,255,255,.4)" stroke-width="1.5" stroke-dasharray="3 4"/>
            </svg>
            <h2>شبكة مساعدات منظمة</h2>
            <p>تابع المخزون والدفعات والمخازن، ونسّق التوزيع على العائلات المستفيدة من مكان واحد وبثقة.</p>
        </div>
    </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var passwordInput = document.getElementById('password');
            var toggleButton = document.getElementById('togglePassword');
            if (!passwordInput || !toggleButton) {
                return;
            }
            var showEye =
                '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
            var hideEye =
                '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.12 10.12 0 0 1 12 20c-7 0-11-8-11-8a21.94 21.94 0 0 1 5.06-7.94"/><path d="M1 1l22 22"/></svg>';
            toggleButton.innerHTML = showEye;
            toggleButton.addEventListener('click', function() {
                var isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                toggleButton.innerHTML = isPassword ? hideEye : showEye;
                toggleButton.setAttribute('aria-pressed', String(isPassword));
                toggleButton.setAttribute('aria-label', isPassword ? 'إخفاء كلمة المرور' :
                    'إظهار كلمة المرور');
            });

            var loginForm = passwordInput.closest('form');
            loginForm.addEventListener('submit', function(event) {
                if (!loginForm.checkValidity() || loginForm.classList.contains('is-submitting')) {
                    return;
                }
                loginForm.classList.add('is-submitting');
                loginForm.setAttribute('aria-busy', 'true');
            });

            window.addEventListener('pageshow', function() {
                loginForm.classList.remove('is-submitting');
                loginForm.removeAttribute('aria-busy');
            });
        });
    </script>
</body>

</html>
