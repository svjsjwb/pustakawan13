<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Perpustakaan Tiga Serangkai'); ?></title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/navbar.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/footer.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/user-layout.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/user-theme.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/premium-dropdown.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/guest-approval.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/activity-popup.css')); ?>?v=<?php echo e(file_exists(public_path('css/activity-popup.css')) ? filemtime(public_path('css/activity-popup.css')) : '1.0'); ?>">

    
    <script>
        (function() {
            var dbTheme = <?php echo json_encode(Auth::check() ? Auth::user()->theme ?? null : null, 15, 512) ?>;
            var storedTheme = localStorage.getItem('lib_theme');
            var theme = storedTheme === 'dark' || storedTheme === 'light' ?
                storedTheme :
                (dbTheme === 'dark' || dbTheme === 'light' ? dbTheme : 'light');
            if (theme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.removeAttribute('data-theme');
            }
            localStorage.setItem('lib_theme', theme);

            var dbDensity = <?php echo json_encode(Auth::check() ? Auth::user()->layout_density ?? null : null, 15, 512) ?>;
            var density = dbDensity || localStorage.getItem('lib_density') || 'normal';
            document.documentElement.setAttribute('data-density', density);
            localStorage.setItem('lib_density', density);
        })();
    </script>
    <?php echo $__env->yieldPushContent('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/responsive-overrides.css')); ?>?v=<?php echo e(file_exists(public_path('css/responsive-overrides.css')) ? filemtime(public_path('css/responsive-overrides.css')) : time()); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/dark-theme.css')); ?>?v=<?php echo e(file_exists(public_path('css/dark-theme.css')) ? filemtime(public_path('css/dark-theme.css')) : time()); ?>">
</head>

<body>

    <div class="app">
        <?php if (! empty(trim($__env->yieldContent('navbar')))): ?>
            <?php echo $__env->yieldContent('navbar'); ?>
        <?php else: ?>
            <?php echo $__env->make('partials.user-navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?>

        <main class="content ul-content <?php echo $__env->yieldContent('content_class'); ?>">
            <?php if(session('success')): ?>
                <div class="ul-flash ul-flash-success" id="ulFlashSuccess">
                    ✓ <?php echo e(session('success')); ?>

                    <button onclick="this.parentElement.remove()">×</button>
                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="ul-flash ul-flash-error" id="ulFlashError" style="background:#fee2e2;color:#991b1b;border:1px solid #fecaca;padding:12px 16px;border-radius:10px;margin-bottom:16px;display:flex;align-items:center;justify-content:space-between;font-weight:600;font-size:13.5px;">
                    <span>⚠️ <?php echo e(session('error')); ?></span>
                    <button onclick="this.parentElement.remove()" style="background:none;border:none;color:#991b1b;font-size:18px;cursor:pointer;line-height:1;">×</button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    
    <?php if(auth()->guard()->check()): ?>
        <?php if(Auth::user()->role === 'guest' && session('show_guest_approval_popup')): ?>
            <?php
                session()->forget('show_guest_approval_popup');
            ?>
            <div class="guest-approval-overlay" id="guestApprovalPopup" data-user-id="<?php echo e(Auth::id()); ?>">
                <div class="guest-approval-modal">

                    <button type="button" class="guest-approval-close" onclick="closeGuestApprovalPopup()"
                        aria-label="Tutup">
                        &times;
                    </button>

                    <div class="guest-approval-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="12" cy="12" r="9"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <circle cx="12" cy="16" r="1"></circle>
                        </svg>
                    </div>

                    <h3>Akun Belum Disetujui</h3>

                    <p>
                        Akun Anda belum disetujui sebagai member.
                        Silakan menunggu persetujuan administrator untuk
                        menggunakan fitur peminjaman dan reservasi.
                    </p>

                    <button type="button" class="guest-approval-button" onclick="closeGuestApprovalPopup()">
                        Mengerti
                    </button>

                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    
    <?php echo $__env->make('partials.activity-popup', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div id="ulToastContainer"></div>

    <script src="<?php echo e(asset('js/app.js')); ?>"></script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/echo.js']); ?>
    <script src="<?php echo e(asset('js/guest-approval.js')); ?>?v=<?php echo e(file_exists(public_path('js/guest-approval.js')) ? filemtime(public_path('js/guest-approval.js')) : '1.0'); ?>"></script>
    <script>
        // ── Auto-hide flash ───────────────────────────────────────
        setTimeout(() => {
            document.getElementById('ulFlashSuccess')?.remove();
            document.getElementById('ulFlashError')?.remove();
        }, 4000);

        // ── Toast ─────────────────────────────────────────────────
        window.showToast = function(message, type = 'info') {
            const container = document.getElementById('ulToastContainer');
            if (!container) return;
            const icons = {
                success: '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
                error: '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>',
                info: '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/>',
                warning: '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>',
            };
            const toast = document.createElement('div');
            toast.className = `ul-toast ul-toast-${type}`;
            toast.innerHTML =
                `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">${icons[type]||icons.info}</svg><span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(20px)';
                setTimeout(() => toast.remove(), 250);
            }, 3200);
        };

        // ── Favorite toggle ───────────────────────────────────────
        window.toggleFavorite = function(bookId, btn) {
            fetch('/user/favorites/toggle', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                    },
                    body: JSON.stringify({
                        book_id: bookId
                    }),
                })
                .then(r => r.json())
                .then(data => {
                    if (btn) {
                        btn.classList.toggle('favorited', data.favorited);
                        const svg = btn.querySelector('svg');
                        if (svg) svg.setAttribute('fill', data.favorited ? 'currentColor' : 'none');
                    }
                    showToast(data.message, data.favorited ? 'success' : 'info');
                })
                .catch(() => showToast('Gagal mengubah favorit', 'error'));
        };
    </script>

    <?php if(session('cancellation_request_pending')): ?>
        <script>window.setTimeout(() => window.showToast('Permintaan pembatalan telah dikirim dan menunggu persetujuan admin.', 'warning'), 0);</script>
    <?php elseif(session('reservation_cancelled')): ?>
        <script>window.setTimeout(() => window.showToast('Reservasi berhasil dibatalkan.', 'success'), 0);</script>
    <?php endif; ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH C:\laragon\pustakawan13\resources\views/layouts/user.blade.php ENDPATH**/ ?>