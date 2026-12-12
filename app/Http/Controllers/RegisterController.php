<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeMail;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->where(function ($query) use ($request) {
                    $query->whereRaw('LOWER(email) = ?', [
                        strtolower(trim((string) $request->input('email'))),
                    ]);
                }),
            ],

            'division' => [
                'required',
                'string',
                'max:100',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $cleanEmail = strtolower(trim($validated['email']));

        // Registrasi mandiri selalu membuat Guest. Data Member hanya dibuat
        // setelah admin menyetujui pendaftaran.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $cleanEmail,
            'division' => $validated['division'],
            'password' => $validated['password'],
            'role' => 'guest',
        ]);

        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $mailException) {
            Log::warning('Email verifikasi pendaftaran gagal dikirim.', [
                'user_id' => $user->id,
                'recipient' => $user->email,
                'error' => $mailException->getMessage(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | EMAIL SAMBUTAN & NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        try {
            \App\Services\NotificationService::userRegistered($user);
        } catch (\Throwable $mailException) {
            Log::warning(
                'Notifikasi sambutan register gagal dikirim.',
                [
                    'user_id' => $user->id,
                    'recipient' => $user->email,
                    'error' => $mailException->getMessage(),
                ]
            );
        }

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Pendaftaran berhasil. Verifikasi email Anda, lalu tunggu persetujuan Admin.'
            );
    }
}