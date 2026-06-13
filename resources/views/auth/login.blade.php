@php $isRtl = app()->getLocale() === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" @if($isRtl) dir="rtl" @endif>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('app.login_title') }} — {{ __('app.app_name') }}</title>
    @if($isRtl)
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: {{ $isRtl ? "'Cairo', sans-serif" : "'Inter', sans-serif" }};
            background: #0f3460;
            position: relative;
            overflow: hidden;
        }
        /* Cercles décoratifs en arrière-plan */
        .bg-circle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.06;
            background: #e2b96a;
        }
        .bg-circle.c1 { width: 600px; height: 600px; top: -300px; {{ $isRtl ? 'left' : 'right' }}: -200px; }
        .bg-circle.c2 { width: 400px; height: 400px; bottom: -150px; {{ $isRtl ? 'right' : 'left' }}: -100px; }
        .bg-circle.c3 { width: 200px; height: 200px; top: 40%; {{ $isRtl ? 'right' : 'left' }}: 10%; }

        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            padding: 20px;
        }
        .login-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 25px 80px rgba(0,0,0,0.35);
            overflow: hidden;
        }
        .login-header {
            padding: 36px 28px 20px;
            text-align: center;
        }
        .login-header .brand-circle {
            width: 72px; height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e2b96a, #c49a3c);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #fff;
            margin-bottom: 16px;
            box-shadow: 0 8px 24px rgba(226,185,106,0.3);
        }
        .login-header h4 {
            color: #1a1a2e;
            font-weight: 800;
            margin: 0 0 4px;
            font-size: 1.3rem;
            letter-spacing: -0.3px;
        }
        .login-header p {
            color: #6c757d;
            font-size: 0.85rem;
            margin: 0;
        }
        .login-body { padding: 4px 28px 32px; }

        .form-group {
            margin-bottom: 18px;
            position: relative;
        }
        .form-group label {
            font-weight: 600;
            color: #1a1a2e;
            font-size: 0.82rem;
            margin-bottom: 6px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .input-icon {
            position: relative;
        }
        .input-icon .form-control {
            border-radius: 12px;
            padding: 12px 14px 12px 42px;
            border: 2px solid #e9ecef;
            font-size: 0.92rem;
            transition: all 0.2s;
            background: #f8f9fa;
        }
        .input-icon .icon-left {
            position: absolute;
            {{ $isRtl ? 'right' : 'left' }}: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
            font-size: 1.1rem;
            transition: color 0.2s;
        }
        .input-icon .form-control:focus {
            border-color: #e2b96a;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(226,185,106,0.12);
            outline: none;
        }
        .input-icon .form-control:focus ~ .icon-left,
        .input-icon .form-control:focus + .icon-left { color: #e2b96a; }

        .btn-login {
            background: linear-gradient(135deg, #1a1a2e, #0f3460);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 13px;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            transition: all 0.3s;
            width: 100%;
            cursor: pointer;
            margin-top: 6px;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #e2b96a, #c49a3c);
            color: #1a1a2e;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(226,185,106,0.4);
        }
        .login-footer {
            text-align: center;
            margin-top: 20px;
        }
        .login-footer a {
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 600;
            transition: color 0.2s;
        }
        .login-footer a:hover { color: #e2b96a; }

        .alert {
            border-radius: 10px;
            font-size: 0.85rem;
            padding: 10px 14px;
        }

        @media (max-width: 480px) {
            .login-wrapper { padding: 12px; }
            .login-header { padding: 28px 20px 14px; }
            .login-body { padding: 0 20px 24px; }
        }
    </style>
</head>
<body>

<div class="bg-circle c1"></div>
<div class="bg-circle c2"></div>
<div class="bg-circle c3"></div>

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <div class="brand-circle">
                <i class="bi bi-gem"></i>
            </div>
            <h4>{{ __('app.app_name') }}</h4>
            <p>{{ __('app.login_subtitle') }}</p>
        </div>
        <div class="login-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>{{ __('app.username_label') }}</label>
                    <div class="input-icon">
                        <i class="bi bi-person icon-left"></i>
                        <input type="text" name="username"
                               class="form-control @error('username') is-invalid @enderror"
                               placeholder="{{ __('app.username_placeholder') }}"
                               value="{{ old('username') }}"
                               autocomplete="username" autofocus required>
                    </div>
                </div>
                <div class="form-group">
                    <label>{{ __('app.password_label') }}</label>
                    <div class="input-icon">
                        <i class="bi bi-lock icon-left"></i>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="{{ __('app.password_placeholder') }}"
                               autocomplete="current-password" required>
                    </div>
                </div>
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('app.btn_login') }}
                </button>
            </form>
        </div>
    </div>

    <div class="login-footer">
        <a href="{{ route('lang.switch', __('app.lang_switch')) }}">
            <i class="bi bi-translate me-1"></i>{{ __('app.lang_btn') }}
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
