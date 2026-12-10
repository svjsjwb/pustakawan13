<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeMail;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;

class GoogleAuthController extends Controller
{
    private function generateMemberNumber(): string
    {
        $lastNumber = Member::where('member_number', 'like', 'MBR-%')
            ->orderByDesc('id')
            ->value('member_number');

        if ($lastNumber && preg_match('/^MBR-(\d+)$/', $lastNumber, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        } else {
            $nextNumber = 1;
        }

        do {
            $memberNumber = 'MBR-' . str_pad(
                (string) $nextNumber,
                6,
                '0',
                STR_PAD_LEFT
            );

            $nextNumber++;
        } while (
            Member::where('member_number', $memberNumber)->exists()
        );

        return $memberNumber;
    }

    /**
     * Membuat instance driver Google Socialite dengan CA bundle lokal jika tersedia.
     */
    private function googleDriver()
    {
        $driver = Socialite::driver('google');
        $caBundle = 'C:\\laragon\\etc\\ssl\\cacert.pem';

        if (is_file($caBundle)) {
            $driver->setHttpClient(new \GuzzleHttp\Client([
                'verify' => $caBundle,
            ]));
        }

        return $driver;
    }

    /**
     * Redirect user ke halaman login Google.
     */
    public function redirect(Request $request)
    {
        if (!$request->session()->get('turnstile_verified_for_google')) {
            return redirect()
                ->route('login')
                ->with('error', 'Verifikasi keamanan diperlukan. Silakan coba lagi.');
        }

        $verifiedAt = $request->session()->get('turnstile_verified_at');
        if (!$verifiedAt || (now()->timestamp - $verifiedAt) > 300) {
            $request->session()->forget(['turnstile_verified_for_google', 'turnstile_verified_at']);
            return redirect()
                ->route('login')
                ->with('error', 'Verifikasi keamanan kedaluwarsa. Silakan coba lagi.');
        }

        $request->session()->forget(['turnstile_verified_for_google', 'turnstile_verified_at']);

        return $this->googleDriver()
            ->stateless()
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    /**
     * Verify Turnstile token dari Google login flow.
     * Set session flag dan redirect ke Google OAuth.
     */
    public function verifyAndRedirect(Request $request)
    {
        if (!$this->validateTurnstile($request)) {
            return redirect()
                ->route('login')
                ->withErrors(['captcha' => 'Verifikasi CAPTCHA tidak valid atau sudah kedaluwarsa. Silakan coba lagi.']);
        }

        $request->session()->put('turnstile_verified_for_google', true);
        $request->session()->put('turnstile_verified_at', now()->timestamp);

        return redirect()->route('google.redirect');
    }

    /**
     * Menerima callback dari Google.
     */
    public function callback()
    {
        try {
            $googleUser = $this->googleDriver()
                ->stateless()
                ->user();
        } catch (\Throwable $e) {
            Log::warning('Google OAuth callback gagal', [
                'error' => $e->getMessage(),
                'url'   => request()->fullUrl(),
            ]);

            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Login Google gagal: ' . $e->getMessage() . '. Silakan coba lagi.'
                );
        }

        $googleId = (string) $googleUser->getId();

        $googleEmail = strtolower(
            trim((string) $googleUser->getEmail())
        );

        $googleName = $googleUser->getName()
            ?: $googleUser->getNickname()
            ?: 'User';

        if ($googleId === '' || $googleEmail === '') {
            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Akun Google tidak menyediakan identitas email yang valid.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | CARI USER YANG SUDAH ADA
        |--------------------------------------------------------------------------
        */

        $user = User::where('google_id', $googleId)->first();

        if (!$user) {
            $user = User::whereRaw(
                'LOWER(email) = ?',
                [$googleEmail]
            )->first();
        }

        /*
        |--------------------------------------------------------------------------
        | CEK DATA MEMBER YANG SUDAH DIDAFTARKAN MANUAL OLEH ADMIN
        |--------------------------------------------------------------------------
        |
        | Jika admin sudah menginput data anggota manual di web admin dengan email ini,
        | otomatis setujui user (role: member) ketika login via Google tanpa harus
        | menunggu persetujuan admin lagi.
        |
        */

        $existingMember = Member::whereRaw(
            'LOWER(email) = ?',
            [$googleEmail]
        )->first();

        /*
        |--------------------------------------------------------------------------
        | USER GOOGLE BARU
        |--------------------------------------------------------------------------
        |
        | Jika user belum ada dan belum pernah didaftarkan admin, simpan session
        | dan arahkan ke form pemilihan divisi.
        | Jika sudah didaftarkan admin, langsung buat akun User sebagai member.
        |
        */

        if (!$user) {
            if ($existingMember) {
                // Admin sudah mendaftarkan data anggota di web admin!
                // Langsung buat User sebagai 'member' (otomatis disetujui).
                $user = User::create([
                    'name'      => $existingMember->name ?: $googleName,
                    'email'     => $googleEmail,
                    'google_id' => $googleId,
                    'phone'     => $existingMember->phone,
                    'role'      => 'member',
                    'password'  => null,
                ]);

                $existingMember->update([
                    'user_id' => $user->id,
                ]);

                app(\App\Services\MemberStatusService::class)->sync($existingMember);

                return $this->loginUser($user);
            }

            session([
                'google_registration' => [
                    'google_id' => $googleId,
                    'name'      => $googleName,
                    'email'     => $googleEmail,
                ],
            ]);

            return redirect()
                ->route('google.complete');
        }

        /*
        |--------------------------------------------------------------------------
        | USER SUDAH ADA
        |--------------------------------------------------------------------------
        |
        | Sinkronkan identitas Google.
        |
        */

        $user->forceFill([
            'name'      => $user->name ?: $googleName,
            'email'     => $googleEmail,
            'google_id' => $googleId,
        ])->save();

        /*
        |--------------------------------------------------------------------------
        | PASTIKAN DATA MEMBER ADA & DIHUBUNGKAN
        |--------------------------------------------------------------------------
        */

        $member = Member::where(
            'user_id',
            $user->id
        )->first();

        if (!$member) {
            $member = $existingMember;
        }

        if (!$member) {
            $member = Member::forceCreate([
                'member_number' => $this->generateMemberNumber(),
                'user_id'       => $user->id,
                'name'          => $googleName,
                'email'         => $googleEmail,
                'division'      => 'Anggota',
                'phone'         => null,
                'address'       => null,
                'nis_nip'       => null,
                'gender'        => null,
                'class'         => null,
                'registered_at' => now()->toDateString(),
                'status'        => 'nonaktif',
            ]);
        } else {
            $updateData = [
                'user_id' => $user->id,
            ];
            if (empty($member->name)) {
                $updateData['name'] = $googleName;
            }
            if (empty($member->email)) {
                $updateData['email'] = $googleEmail;
            }
            $member->update($updateData);

            // Jika akun user masih berstatus 'guest' tapi data member sudah ada (didaftarkan admin),
            // otomatis ubah role menjadi 'member' (langsung disetujui)!
            if ($user->role === 'guest') {
                $user->update(['role' => 'member']);
            }
        }

        if ($member) {
            app(\App\Services\MemberStatusService::class)->sync($member);
        }

        /*
        |--------------------------------------------------------------------------
        | LOGIN USER YANG SUDAH ADA
        |--------------------------------------------------------------------------
        */

        return $this->loginUser($user);
    }

    /**
     * Menampilkan form pelengkap data untuk Google user baru.
     */
    public function completeForm()
    {
        $googleRegistration = session('google_registration');

        if (!$googleRegistration) {
            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Data pendaftaran Google tidak ditemukan. Silakan login dengan Google lagi.'
                );
        }

        return view(
            'auth.google-complete',
            compact('googleRegistration')
        );
    }

    /**
     * Menyelesaikan pendaftaran Google user baru.
     */
    public function complete(Request $request)
    {
        $googleRegistration = session('google_registration');

        if (!$googleRegistration) {
            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Data pendaftaran Google tidak ditemukan. Silakan login dengan Google lagi.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI DIVISI
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'division' => [
                'required',
                'string',
                'max:100',
                'in:Center Of Excellence,Digital Business,E-Publishing,Finance,General Trading,HR & GA,HSE,IQA,IT,Marketing,MTIS Perpuskita dan Tisera,MTIS Planning and Development,People Development Center,Production,School Book Sales,School Book Publishing,SCM,TAX',
            ],

        ], [
            'division.required' => 'Divisi wajib dipilih.',
            'division.in'       => 'Divisi yang dipilih tidak valid.',

            'password.required'  => 'Password wajib dibuat.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | CEK ULANG EMAIL
        |--------------------------------------------------------------------------
        |
        | Untuk mencegah duplikasi jika email sudah terdaftar
        | sebelum form ini dikirim.
        |
        */

        $existingUser = User::whereRaw(
            'LOWER(email) = ?',
            [strtolower($googleRegistration['email'])]
        )->first();

        if ($existingUser) {
            session()->forget('google_registration');

            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Email Google tersebut sudah terdaftar. Silakan login kembali.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | BUAT USER + MEMBER
        |--------------------------------------------------------------------------
        */

        $existingMember = Member::whereRaw(
            'LOWER(email) = ?',
            [strtolower($googleRegistration['email'])]
        )->first();

        // Jika email cocok dengan data yang didaftarkan admin, otomatis jadikan 'member' (disetujui)
        $role = $existingMember ? 'member' : 'guest';

        $user = DB::transaction(function () use (
            $googleRegistration,
            $validated,
            $existingMember,
            $role
        ) {
            $user = User::create([
                'name'      => $validated['name'],
                'email'     => $googleRegistration['email'],
                'google_id' => $googleRegistration['google_id'],
                'password'  => null,
                'role'      => $role,
            ]);

            if ($existingMember) {
                $existingMember->update([
                    'user_id'  => $user->id,
                    'name'     => $validated['name'],
                    'division' => $validated['division'],
                ]);
                $member = $existingMember;
            } else {
                $member = Member::forceCreate([
                    'member_number' => $this->generateMemberNumber(),
                    'user_id'       => $user->id,
                    'name'          => $validated['name'],
                    'email'         => $googleRegistration['email'],
                    'division'      => $validated['division'],
                    'phone'         => null,
                    'address'       => null,
                    'nis_nip'       => null,
                    'gender'        => null,
                    'class'         => null,
                    'registered_at' => now()->toDateString(),
                    'status'        => 'nonaktif',
                ]);
            }

            app(\App\Services\MemberStatusService::class)->sync($member);

            return $user;
        });

        /*
        |--------------------------------------------------------------------------
        | HAPUS SESSION PENDAFTARAN GOOGLE
        |--------------------------------------------------------------------------
        */

        session()->forget('google_registration');

        /*
        |--------------------------------------------------------------------------
        | EMAIL SAMBUTAN & NOTIFIKASI PENDAFTARAN GOOGLE
        |--------------------------------------------------------------------------
        */

        if ($user->email) {
            try {
                \App\Services\NotificationService::userRegistered($user);
            } catch (\Throwable $mailException) {
                Log::warning(
                    'Email sambutan Google gagal dikirim.',
                    [
                        'user_id'   => $user->id,
                        'recipient' => $user->email,
                        'error'     => $mailException->getMessage(),
                    ]
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | LOGIN
        |--------------------------------------------------------------------------
        */

        Auth::login($user);

        request()->session()->regenerate();
        request()->session()->flash('just_logged_in', true);
        request()->session()->put('just_logged_in', true);

        if ($user->role === 'guest') {
            request()->session()->put('show_guest_approval_popup', true);
        }

        /*
        |--------------------------------------------------------------------------
        | FIRST LOGIN NOTIFICATION
        |--------------------------------------------------------------------------
        */

        \App\Services\NotificationService::firstLogin(
            $user,
            request()->ip(),
            request()->userAgent()
        );

        /*
        |--------------------------------------------------------------------------
        | LAST LOGIN
        |--------------------------------------------------------------------------
        */

        $user->forceFill([
            'last_login_at' => now(),
        ])->save();

        /*
        |--------------------------------------------------------------------------
        | GOOGLE USER BARU → DASHBOARD
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'member') {
            return redirect()
                ->route('dashboard')
                ->with(
                    'success',
                    'Login berhasil. Akun Anda telah disetujui sebagai member.'
                );
        }

        return redirect()
            ->route('dashboard')
            ->with(
                'success',
                'Pendaftaran berhasil. Akun Anda sedang menunggu persetujuan Admin.'
            );
    }

    /**
     * Login user yang sudah ada dan redirect berdasarkan role.
     */
    private function loginUser(User $user)
    {
        $isFirstLogin = is_null($user->last_login_at);

        Auth::login($user);

        request()->session()->regenerate();
        request()->session()->flash('just_logged_in', true);
        request()->session()->put('just_logged_in', true);

        if ($user->role === 'guest') {
            request()->session()->put('show_guest_approval_popup', true);
        }

        /*
        |--------------------------------------------------------------------------
        | FIRST LOGIN NOTIFICATION
        |--------------------------------------------------------------------------
        */

        if ($isFirstLogin) {
            \App\Services\NotificationService::firstLogin(
                $user,
                request()->ip(),
                request()->userAgent()
            );
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE LAST LOGIN
        |--------------------------------------------------------------------------
        */

        $user->forceFill([
            'last_login_at' => now(),
        ])->save();

        /*
        |--------------------------------------------------------------------------
        | REDIRECT BERDASARKAN ROLE
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'admin') {
            return redirect()
                ->route('dashboard')
                ->with(
                    'success',
                    'Selamat datang di Dashboard Admin.'
                );
        }

        if ($user->role === 'guest') {
            return redirect()
                ->route('dashboard')
                ->with(
                    'success',
                    'Login berhasil. Akun Anda sedang menunggu persetujuan Admin.'
                );
        }

        return redirect()
            ->route('dashboard')
            ->with(
                'success',
                'Login berhasil.'
            );
    }

    /**
     * Validasi Cloudflare Turnstile token.
     */
    private function validateTurnstile(Request $request): bool
    {
        $request->validate([
            'cf-turnstile-response' => ['required', 'string'],
        ], [
            'cf-turnstile-response.required' => 'Silakan selesaikan verifikasi CAPTCHA terlebih dahulu.',
        ]);

        try {
            $caBundle = 'C:\\laragon\\etc\\ssl\\cacert.pem';
            $httpRequest = Http::asForm()->timeout(10);

            if (is_file($caBundle)) {
                $httpRequest = $httpRequest->withOptions(['verify' => $caBundle]);
            }

            $captchaResponse = $httpRequest->post(
                'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                [
                    'secret' => config('services.turnstile.secret_key'),
                    'response' => $request->input('cf-turnstile-response'),
                    'remoteip' => $request->ip(),
                ]
            );

            $captchaResult = $captchaResponse->json();

            return $captchaResponse->successful()
                && is_array($captchaResult)
                && ($captchaResult['success'] ?? false);
        } catch (\Throwable $e) {
            return false;
        }
    }
}
