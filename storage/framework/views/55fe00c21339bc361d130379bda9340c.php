<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Lupa Password – Perpustakaan Tiga Serangkai</title>
    <meta name="description" content="Reset password akun Perpustakaan Tiga Serangkai">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet"
        href="<?php echo e(asset('css/login.css')); ?>?v=<?php echo e(file_exists(public_path('css/login.css')) ? filemtime(public_path('css/login.css')) : '1.0'); ?>">
    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
            background: #0b2c2f;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        .auth-card-panel {
            position: relative;
            z-index: 2;
            width: min(500px, 92vw);
            background: #ffffff;
            border-radius: 26px;
            box-shadow: 0 24px 60px -12px rgba(0, 0, 0, 0.4);
            padding: 44px 44px 36px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
        }

        .auth-header {
            margin-bottom: 26px;
            text-align: left;
        }

        .auth-header h2 {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin: 0 0 10px;
            line-height: 1.15;
            text-transform: uppercase;
        }

        .auth-header p {
            font-size: 14.5px;
            color: #64748b;
            line-height: 1.6;
            margin: 0;
            font-weight: 400;
        }

        .auth-card-panel .form-group {
            margin-bottom: 22px !important;
        }

        .auth-card-panel .form-group label {
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .auth-card-panel .input-wrapper {
            height: 48px;
            border-radius: 12px;
            border-color: #cbd5e1;
        }

        .auth-card-panel .input-icon {
            width: 46px;
            color: #64748b;
        }

        .auth-card-panel .input-icon svg {
            width: 18px;
            height: 18px;
        }

        .auth-card-panel .input-wrapper input {
            font-size: 14px;
            color: #0f172a;
        }

        .auth-card-panel .input-wrapper input::placeholder {
            font-size: 14px;
            color: #94a3b8;
        }

        .auth-card-panel .login-button {
            height: 48px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.4px;
            box-shadow: 0 8px 20px -4px rgba(31, 112, 110, 0.38);
        }

        .alert-box {
            padding: 14px 16px;
            border-radius: 12px;
            font-size: 13.5px;
            line-height: 1.5;
            margin-bottom: 22px;
            font-weight: 500;
            background: #d1fae5;
            color: #065f46;
            border: none;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }

        .input-error {
            border-color: #ef4444 !important;
        }

        .error-message {
            display: block;
            margin-top: 8px;
            font-size: 13px;
            color: #dc2626;
            font-weight: 500;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            align-self: flex-start;
            gap: 8px;
            margin-top: 22px;
            color: #1f706e;
            font-size: 14.5px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            padding: 4px 0;
        }

        .back-link svg {
            transition: transform 0.2s ease;
        }

        .back-link:hover {
            color: #165b59;
        }

        .back-link:hover svg {
            transform: translateX(-3px);
        }

        @media (max-width: 600px) {
            .auth-card-panel {
                padding: 36px 28px 30px;
                border-radius: 22px;
                width: min(460px, 92vw);
            }

            .auth-header h2 {
                font-size: 24px;
            }

            .auth-header p {
                font-size: 13.5px;
            }
        }

        @media (max-width: 480px) {
            .auth-card-panel {
                padding: 30px 22px 26px;
                border-radius: 20px;
            }

            .auth-header h2 {
                font-size: 22px;
            }

            .auth-header p {
                font-size: 13px;
            }

            .back-link {
                font-size: 13.5px;
            }
        }
    </style>
</head>

<body>

    <main class="login-page">
        <div class="login-background"></div>

        <div class="auth-card-panel">
            <div class="auth-header">
                <h2>Lupa Password</h2>
                <p>Masukkan email yang terdaftar. Kami akan mengirimkan kode OTP 6 digit untuk verifikasi.</p>
            </div>

            <?php if(session('success') || session('status')): ?>
                <div class="alert-box alert-success">
                    <?php echo e(session('success') ?? session('status')); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('password.email')); ?>" class="login-form">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <div class="input-wrapper <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <span class="input-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                        </span>
                        <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>"
                            placeholder="budi@contoh.com" required autocomplete="email" autofocus>
                    </div>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-message"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <button type="submit" class="login-button">
                    <span>KIRIM OTP</span>
                </button>
            </form>

            <a class="back-link" href="<?php echo e(route('login')); ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Kembali ke Login
            </a>
        </div>
    </main>

</body>

</html>
<?php /**PATH C:\laragon\pustakawan13\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>