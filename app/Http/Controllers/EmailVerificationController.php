<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EmailVerificationController extends Controller
{
    public function verify(Request $request, int $id, string $hash)
    {
        if (!$request->hasValidSignature()) {
            abort(403, 'Tautan verifikasi tidak valid atau sudah kedaluwarsa.');
        }

        $user = User::findOrFail($id);

        if (!hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            abort(403, 'Tautan verifikasi tidak cocok dengan email akun.');
        }

        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        return redirect()->route('login')
            ->with('success', 'Email berhasil diverifikasi. Silakan login dan tunggu persetujuan Admin.');
    }

    public function resend(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->hasVerifiedEmail()) {
            return back()->with('success', 'Email akun sudah terverifikasi.');
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim ulang email verifikasi.', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Email verifikasi gagal dikirim. Coba beberapa saat lagi.');
        }

        return back()->with('success', 'Tautan verifikasi telah dikirim ulang ke email Anda.');
    }
}
