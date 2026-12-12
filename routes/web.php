<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookCopyController;
use App\Http\Controllers\CirculationController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoleAwareNavigationController;
use App\Http\Controllers\UserAnnouncementController;
use App\Http\Controllers\UserBorrowingController;
use App\Http\Controllers\UserCatalogController;
use App\Http\Controllers\UserFavoriteController;
use App\Http\Controllers\UserHelpController;
use App\Http\Controllers\UserHistoryController;
use App\Http\Controllers\UserHomeController;
use App\Http\Controllers\UserNotificationController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\UserReservationController;
use Illuminate\Support\Facades\Route;

// ============================================================
// LANDING
// ============================================================
Route::get('/', function () {
    return response()
        ->view('landing')
        ->header('Cache-Control', 'public, max-age=300, stale-while-revalidate=60');
})->name('landing');

// ============================================================
// AUTENTIKASI (GUEST - tidak perlu login)
// ============================================================
Route::middleware('guest')->group(function () {
    // Tampilkan halaman login
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    // Proses login (email + password → redirect berdasarkan role)
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    // Lupa password dengan OTP email
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showEmailForm'])
        ->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('/forgot-password/otp', [ForgotPasswordController::class, 'showOtpForm'])
        ->name('password.otp');
    Route::post('/forgot-password/otp', [ForgotPasswordController::class, 'verifyOtp'])
        ->middleware('throttle:10,1')
        ->name('password.otp.verify');
    Route::post('/forgot-password/otp/resend', [ForgotPasswordController::class, 'resendOtp'])
        ->middleware('throttle:3,1')
        ->name('password.otp.resend');
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])
        ->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])
        ->name('password.update');

    // Registrasi
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('register.store');

    // Google OAuth
    Route::post('/auth/google/verify', [GoogleAuthController::class, 'verifyAndRedirect'])
        ->middleware('throttle:5,1')
        ->name('google.verify');
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
        ->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
        ->name('google.callback');
    Route::get('/auth/google/complete', [GoogleAuthController::class, 'completeForm'])
        ->name('google.complete');
    Route::post('/auth/google/complete', [GoogleAuthController::class, 'complete'])
        ->name('google.complete.store');
});

// Verifikasi email pendaftar Guest melalui tautan bertanda tangan.
Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('verification.send');

// Logout (butuh autentikasi)
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// URL navigasi bersama admin/user. Controller memilih halaman berdasarkan role.
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [RoleAwareNavigationController::class, 'dashboard'])->name('dashboard');
    Route::get('/catalog', [RoleAwareNavigationController::class, 'catalog'])->name('catalog');
    Route::get('/reservations', [RoleAwareNavigationController::class, 'reservations'])->name('reservations.index');
    Route::get('/borrowings', [RoleAwareNavigationController::class, 'borrowings'])->name('borrowings.index');
    Route::get('/peminjaman', [RoleAwareNavigationController::class, 'borrowings'])->name('user.borrowings');
    Route::get('/pinjam', [RoleAwareNavigationController::class, 'borrowings'])->name('pinjam');
    Route::get('/user/loans', [RoleAwareNavigationController::class, 'borrowings'])->name('user.loans');
    Route::get('/history', [RoleAwareNavigationController::class, 'history'])->name('history');
    Route::patch('/borrowings/{borrowing}/extend', [RoleAwareNavigationController::class, 'extend'])->name('borrowings.extend');
    Route::post('/activities/{activity}/read', [ActivityController::class, 'markAsRead'])->name('activities.markAsRead');
});

// ============================================================
// HALAMAN ADMIN  (middleware: auth + role admin)
// ============================================================
Route::middleware(['auth', 'admin'])->group(function () {
    // BUKU
    // Lookup ISBN tetap dipertahankan dari backend admin lama.
    Route::get('/books/isbn-lookup', [
        BookController::class,
        'isbnLookup'
    ])->name('books.isbn.lookup');

    Route::resource('books', BookController::class);

    // Book Copies
    Route::prefix('books/{book}/copies')
        ->name('books.copies.')
        ->group(function () {
            Route::get('/', [
                BookCopyController::class,
                'index'
            ])->name('index');

            Route::get('/create', [
                BookCopyController::class,
                'create'
            ])->name('create');

            Route::post('/', [
                BookCopyController::class,
                'store'
            ])->name('store');

            Route::get('/{copy}/edit', [
                BookCopyController::class,
                'edit'
            ])->name('edit');

            Route::put('/{copy}', [
                BookCopyController::class,
                'update'
            ])->name('update');

            Route::delete('/{copy}', [
                BookCopyController::class,
                'destroy'
            ])->name('destroy');
        });

    // SIRKULASI
    Route::post('/borrowings', [CirculationController::class, 'store'])
        ->name('borrowings.store');

    Route::patch('/borrowings/{borrowing}/return', [CirculationController::class, 'returnBook'])
        ->name('borrowings.return');

    Route::patch('/borrowings/{borrowing}/approve-extension', [CirculationController::class, 'approveExtension'])
        ->name('borrowings.approveExtension');

    Route::patch('/borrowings/{borrowing}/reject-extension', [CirculationController::class, 'rejectExtension'])
        ->name('borrowings.rejectExtension');

    Route::post('/reservations', [
        ReservationController::class,
        'store'
    ])->name('reservations.store');

    Route::patch('/reservations/{reservation}/status', [
        ReservationController::class,
        'updateStatus'
    ])->name('reservations.updateStatus');

    Route::patch('/reservations/{reservation}/cancellation', [ReservationController::class, 'resolveCancellationRequest'])
        ->name('reservations.resolveCancellation');

    Route::delete('/reservations/{reservation}', [
        ReservationController::class,
        'destroy'
    ])->name('reservations.destroy');

    Route::get('/reservations-feed', [ReservationController::class, 'statusFeed'])
        ->name('reservations.statusFeed');

    // LAPORAN
    Route::get('/laporan', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/laporan/create', [ReportController::class, 'create'])
        ->name('reports.create');

    Route::post('/laporan', [ReportController::class, 'store'])
        ->name('reports.store');

    Route::get('/laporan/{id}/edit', [ReportController::class, 'edit'])
        ->name('reports.edit');

    Route::put('/laporan/{id}', [ReportController::class, 'update'])
        ->name('reports.update');

    Route::delete('/laporan/{id}', [ReportController::class, 'destroy'])
        ->name('reports.destroy');

    // ANGGOTA
    Route::patch(
        '/members/pending/{user}/approve',
        [MemberController::class, 'approve']
    )->name('members.approve');

    Route::delete(
        '/members/pending/{user}/reject',
        [MemberController::class, 'reject']
    )->name('members.reject');

    Route::resource('members', MemberController::class);

    // AKTIVITAS / PENGUMUMAN (dari Pandu — fitur baru)
    Route::prefix('activities')->name('activities.')->group(function () {
        Route::get('/', [ActivityController::class, 'index'])->name('index');
        Route::post('/', [ActivityController::class, 'store'])->name('store');
        Route::put('/{activity}', [ActivityController::class, 'update'])->name('update');
        Route::delete('/{activity}', [ActivityController::class, 'destroy'])->name('destroy');
        Route::patch('/{activity}/pin', [ActivityController::class, 'pin'])->name('pin');
        Route::post('/{activity}/read', [ActivityController::class, 'markAsRead'])->name('markAsRead');
    });
});

Route::middleware(['auth', 'role.user'])->group(function () {
    // BERANDA
    Route::get('/home', [UserHomeController::class, 'index'])->name('user.home');
    Route::get('/user/search', [UserHomeController::class, 'search'])->name('user.search');

    // KATALOG
    Route::get('/user/catalog', [UserCatalogController::class, 'index'])->name('user.catalog');

    // PEMINJAMAN AKTIF & PERMINTAAN PINJAM
    Route::post('/user/loans/request', [UserBorrowingController::class, 'store'])->name('user.loans.store');
    Route::patch('/user/loans/{borrowing}/extend', [UserBorrowingController::class, 'requestExtension'])->name('user.loans.extend');

    // FAVORIT
    Route::get('/user/favorites', [UserFavoriteController::class, 'index'])->name('user.favorites');
    Route::post('/user/favorites/toggle', [UserFavoriteController::class, 'toggle'])->name('user.favorites.toggle');
    Route::get('/user/favorites/check', [UserFavoriteController::class, 'check'])->name('user.favorites.check');

    // RESERVASI
    Route::get('/user/reservations', [UserReservationController::class, 'index'])->name('user.reservations');
    Route::get('/user/reservations-feed', [UserReservationController::class, 'statusFeed'])->name('user.reservations.statusFeed');
    Route::post('/user/reservations/{reservation}/cancel', [UserReservationController::class, 'cancel'])->name('user.reservations.cancel');
    Route::get('/user/reservations/{reservation}', [UserReservationController::class, 'show'])->name('user.reservations.show');
    Route::post('/user/reservations', [UserReservationController::class, 'store'])->name('user.reservations.store');
    Route::post('/user/reservations/{reservation}/cancel', [UserReservationController::class, 'cancel'])->name('user.reservations.cancel');

    // PENGUMUMAN
    Route::get('/user/announcements', [UserAnnouncementController::class, 'index'])->name('user.announcements');

    // NOTIFIKASI
    Route::get('/notifications', [NotificationController::class, 'index'])->name('user.notifications');
    Route::post('/user/notifications/dismiss', [UserNotificationController::class, 'dismiss'])->name('user.notifications.dismiss');
    Route::post('/user/notifications/dismiss-all', [UserNotificationController::class, 'dismissAll'])->name('user.notifications.dismiss-all');

    // BANTUAN
    Route::get('/user/help', [UserHelpController::class, 'index'])->name('user.help');
});

Route::middleware('auth')->group(function () {
    // RIWAYAT — bisa diakses semua user terautentikasi (member, guest, admin)
    Route::get('/user/history', [UserHistoryController::class, 'index'])->name('user.history');

    // PROFIL — bisa diakses guest maupun member
    Route::get('/user/profile', [UserProfileController::class, 'index'])
        ->name('user.profile');

    Route::post('/user/profile/update', [UserProfileController::class, 'update'])
        ->name('user.profile.update');

    Route::post('/user/profile/password', [UserProfileController::class, 'changePassword'])
        ->name('user.profile.password');

    // Reset password via OTP di dalam halaman profil pengguna
    Route::post('/user/profile/security/otp/send', [UserProfileController::class, 'sendSecurityOtp'])
        ->name('user.profile.security.otp.send');
    Route::post('/user/profile/security/otp/verify', [UserProfileController::class, 'verifySecurityOtp'])
        ->name('user.profile.security.otp.verify');
    Route::post('/user/profile/security/otp/resend', [UserProfileController::class, 'resendSecurityOtp'])
        ->name('user.profile.security.otp.resend');
    Route::post('/user/profile/security/otp/reset', [UserProfileController::class, 'resetSecurityPassword'])
        ->name('user.profile.security.otp.reset');

    Route::post('/user/profile/preferences', [UserProfileController::class, 'updatePreferences'])
        ->name('user.profile.preferences');
});

// ============================================================
// API NOTIFIKASI (AUTH)
// ============================================================
Route::middleware('auth')->group(function () {
    Route::get('/api/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/api/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/api/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
});

// ============================================================
// EMAIL PREVIEW (LOCAL DEV)
// ============================================================
Route::prefix('email-preview')->group(function () {
    Route::get('/welcome', function () {
        $user = \App\Models\User::first() ?? new \App\Models\User(['name' => 'Budi Santoso', 'email' => 'budi.santoso@gmail.com']);
        return (new \App\Mail\WelcomeMail($user))->render();
    });

    Route::get('/first-login', function () {
        $user = \App\Models\User::first() ?? new \App\Models\User(['name' => 'Budi Santoso', 'email' => 'budi.santoso@gmail.com']);
        return (new \App\Mail\FirstLoginMail($user, request()->ip(), request()->userAgent()))->render();
    });

    Route::get('/admin-alert', function () {
        return (new \App\Mail\AdminActivityAlertMail(
            eventTitle: 'Pendaftaran Pengguna Baru',
            messageText: 'Pengguna baru telah mendaftar di sistem perpustakaan.',
            details: [
                'Nama Pengguna' => 'Budi Santoso',
                'Email' => 'budi.santoso@gmail.com',
                'Role' => 'user',
                'Tanggal Daftar' => now()->translatedFormat('d M Y H:i') . ' WIB',
            ],
            actionUrl: url('/members'),
            actionLabel: 'Kelola Anggota'
        ))->render();
    });

    Route::get('/borrowing-returned', function () {
        $borrowing = \App\Models\Borrowing::with(['details.book', 'member'])->first();
        if (!$borrowing) {
            $user = \App\Models\User::first() ?? new \App\Models\User(['name' => 'Budi Santoso', 'email' => 'budi.santoso@gmail.com']);
            $dummyBorrowing = new \App\Models\Borrowing([
                'borrowed_at' => now()->subDays(7),
                'due_at' => now()->addDays(7),
                'returned_at' => now()->toDateString(),
                'status' => 'dikembalikan',
            ]);
            return (new \App\Mail\BorrowingReturnedMail($dummyBorrowing, $user))->render();
        }
        return (new \App\Mail\BorrowingReturnedMail($borrowing))->render();
    });
});
