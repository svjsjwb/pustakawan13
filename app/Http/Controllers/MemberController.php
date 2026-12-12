<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Member;
use App\Models\User;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Reservation;
use App\Services\MemberStatusService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class MemberController extends Controller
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

    private function validationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'division' => [
                'required',
                'string',
                'max:100',
                'in:Center Of Excellence,Digital Business,E-Publishing,Finance,General Trading,HR & GA,HSE,IQA,IT,Marketing,MTIS Perpuskita dan Tisera,MTIS Planning and Development,People Development Center,Production,School Book Sales,School Book Publishing,SCM,TAX'
            ],
            'phone' => ['nullable', 'string', 'max:20'],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'name.required' => 'Nama karyawan wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'division.required' => 'Divisi wajib dipilih.',
            'phone.string' => 'Nomor telepon harus diisi dengan format yang valid.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
        ];
    }

    /**
     * Menampilkan daftar anggota.
     */
    public function index()
    {
        app(MemberStatusService::class)->syncAll();

        $members = Member::with('user')
            ->whereDoesntHave('user', fn ($query) => $query->where('role', 'guest'))
            ->orderByDesc('id')
            ->get();

        $pendingUsers = User::where('role', 'guest')
            ->orderByDesc('created_at')
            ->get();

        return view('members.index', compact('members', 'pendingUsers'));
    }

    /**
     * Form tambah anggota.
     */
    public function create()
    {
        app(MemberStatusService::class)->syncAll();

        $members = Member::with('user')
            ->whereDoesntHave('user', fn ($query) => $query->where('role', 'guest'))
            ->orderByDesc('id')
            ->get();

        $pendingUsers = User::where('role', 'guest')
            ->orderByDesc('created_at')
            ->get();

        $openCreateModal = true;

        return view('members.index', compact('members', 'pendingUsers', 'openCreateModal'));
    }

    /**
     * Menyimpan anggota baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $validated['status'] = 'nonaktif';
        $validated['registered_at'] = now()->toDateString();

        $validated['member_number'] = $this->generateMemberNumber();

        $email = !empty($validated['email']) ? strtolower(trim($validated['email'])) : null;

        if ($email) {
            $validated['email'] = $email;

            // Cari apakah akun User sudah ada berdasarkan email
            $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

            if ($user) {
                // User sudah ada (misal sebelumnya mendaftar mandiri sebagai guest)
                // Otomatis ubah role menjadi member (disetujui oleh admin)
                $wasGuest = ($user->role === 'guest');
                $user->update([
                    'name'  => $validated['name'],
                    'phone' => $validated['phone'] ?? $user->phone,
                    'role'  => 'member',
                ]);

                if ($wasGuest) {
                    try {
                        NotificationService::userApproved($user);
                    } catch (\Throwable $e) {
                        \Log::warning('Gagal kirim notifikasi userApproved: ' . $e->getMessage());
                    }
                }
            } else {
                // Pre-create akun User dengan role 'member'
                // Sehingga ketika user login lewat Google dengan email ini, otomatis langsung disetujui
                $user = User::create([
                    'name'     => $validated['name'],
                    'email'    => $email,
                    'phone'    => $validated['phone'] ?? null,
                    'role'     => 'member',
                    'password' => null,
                ]);
            }

            $validated['user_id'] = $user->id;

            // Cek apakah sudah ada entri Member untuk email atau user_id ini (hindari duplikasi)
            $existingMember = Member::where('user_id', $user->id)
                ->orWhereRaw('LOWER(email) = ?', [$email])
                ->first();

            if ($existingMember) {
                $existingMember->update($validated);
                $member = $existingMember;
            } else {
                $member = Member::forceCreate($validated);
            }
        } else {
            $member = Member::forceCreate($validated);
        }

        app(MemberStatusService::class)->sync($member);

        return redirect()
            ->route('members.index')
            ->with(
                'success',
                'Data anggota berhasil ditambahkan.'
            );
    }

    /**
     * Menampilkan detail anggota.
     */
    public function show(Member $member)
    {
        return view(
            'members.show',
            compact('member')
        );
    }

    /**
     * Form edit anggota.
     */
    public function edit(Member $member)
    {
        return view(
            'members.edit',
            compact('member')
        );
    }

    /**
     * Update data anggota.
     *
     * Status TIDAK berasal dari form.
     */
    public function update(
        Request $request,
        Member $member
    ) {
        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $email = !empty($validated['email']) ? strtolower(trim($validated['email'])) : null;

        if ($email) {
            $validated['email'] = $email;

            if ($member->user) {
                $member->user->update([
                    'name'  => $validated['name'],
                    'email' => $email,
                    'phone' => $validated['phone'] ?? $member->user->phone,
                    'role'  => 'member',
                ]);
            } else {
                $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
                if ($user) {
                    $user->update([
                        'name'  => $validated['name'],
                        'phone' => $validated['phone'] ?? $user->phone,
                        'role'  => 'member',
                    ]);
                } else {
                    $user = User::create([
                        'name'     => $validated['name'],
                        'email'    => $email,
                        'phone'    => $validated['phone'] ?? null,
                        'role'     => 'member',
                        'password' => null,
                    ]);
                }
                $validated['user_id'] = $user->id;
            }
        }

        $member->update($validated);

        app(MemberStatusService::class)->sync($member);

        return redirect()
            ->route('members.index')
            ->with(
                'success',
                'Data karyawan berhasil diperbarui.'
            );
    }

    /**
     * Menyetujui pendaftaran anggota.
     *
     * APPROVAL HANYA MENGUBAH ROLE USER:
     *
     * guest → member
     *
     * Status member TIDAK DIUBAH karena status
     * dikelola oleh MemberStatusService.
     */
    public function approve(User $user)
    {
        if ($user->role !== 'guest') {
            return back()->with('error', 'Hanya akun Guest yang masih menunggu persetujuan yang dapat disetujui.');
        }

        if (!$user->email_verified_at) {
            return back()->with('error', 'Akun belum memverifikasi email. Persetujuan belum dapat dilakukan.');
        }

        DB::transaction(function () use ($user) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($lockedUser->role !== 'guest' || !$lockedUser->email_verified_at) {
                throw new \RuntimeException('Status pendaftaran berubah. Muat ulang daftar pendaftar.');
            }

            $existingMember = Member::where('user_id', $lockedUser->id)->lockForUpdate()->first();

            if (!$existingMember) {
                $existingMember = Member::forceCreate([
                    'user_id' => $lockedUser->id,
                    'member_number' => $this->generateMemberNumber(),
                    'name' => $lockedUser->name,
                    'email' => $lockedUser->email,
                    'division' => $lockedUser->division ?: 'Anggota',
                    'phone' => $lockedUser->phone,
                    'registered_at' => now()->toDateString(),
                    'status' => 'nonaktif',
                ]);
            }

            $lockedUser->update(['role' => 'member']);
            app(MemberStatusService::class)->sync($existingMember);
        });

        try {
            NotificationService::userApproved($user);
        } catch (\Throwable $e) {
            \Log::warning('Gagal mengirim notifikasi persetujuan anggota.', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->route('members.index')->with('success', 'Pendaftaran anggota berhasil disetujui.');
    }

    /**
     * Menolak pendaftaran Guest tanpa menghapus data Member manual.
     */
    public function reject(User $user)
    {
        if ($user->role !== 'guest') {
            return back()->with('error', 'Hanya akun Guest yang masih menunggu persetujuan yang dapat ditolak.');
        }

        $userName = $user->name;
        $userEmail = $user->email;

        DB::transaction(function () use ($user) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($lockedUser->role !== 'guest') {
                throw new \RuntimeException('Status akun berubah. Muat ulang daftar pendaftar.');
            }

            // Tidak menghapus Member berdasarkan email: bisa jadi data manual milik admin.
            $lockedUser->delete();
        });

        try {
            if ($userEmail) {
                NotificationService::userRejected($userName, $userEmail);
            }
        } catch (\Throwable $e) {
            \Log::warning('Gagal mengirim notifikasi penolakan anggota.', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->route('members.index')->with('success', 'Pendaftaran ditolak. Akun Guest telah dihapus.');
    }

    /**
     * Hapus anggota.
     *
     * Anggota TIDAK BOLEH dihapus jika masih memiliki
     * peminjaman aktif.
     *
     * Jika memiliki reservation aktif, BookCopy dan stok
     * dikembalikan terlebih dahulu.
     */
    public function destroy(Member $member)
    {
        /*
        |--------------------------------------------------------------------------
        | CEK PEMINJAMAN AKTIF
        |--------------------------------------------------------------------------
        |
        | Jika masih ada buku yang belum dikembalikan,
        | penghapusan diblokir.
        |
        */

        $hasActiveBorrowing = $member->borrowings()
            ->whereNull('returned_at')
            ->whereIn('status', [
                'dipinjam',
                'diperpanjang',
                'terlambat',
            ])
            ->exists();

        if ($hasActiveBorrowing) {
            return back()->with(
                'error',
                'Anggota tidak dapat dihapus karena masih memiliki buku yang sedang dipinjam. Silakan proses pengembalian buku terlebih dahulu.'
            );
        }

        DB::transaction(function () use ($member) {

            /*
            |--------------------------------------------------------------------------
            | RELEASE RESERVATION AKTIF
            |--------------------------------------------------------------------------
            |
            | Reservation aktif memegang BookCopy dengan status "reserved"
            | dan sudah mengurangi stok buku.
            |
            */

            $activeReservations = $member->reservations()
                ->whereNotIn('status', [
                    'ditolak',
                    'dibatalkan',
                    'selesai',
                ])
                ->lockForUpdate()
                ->get();

            foreach ($activeReservations as $reservation) {

                /*
                |--------------------------------------------------------------------------
                | KEMBALIKAN BOOK COPY
                |--------------------------------------------------------------------------
                */

                if ($reservation->book_copy_id) {

                    $bookCopy = BookCopy::lockForUpdate()
                        ->find($reservation->book_copy_id);

                    if (
                        $bookCopy &&
                        $bookCopy->status === 'reserved'
                    ) {
                        $bookCopy->update([
                            'status' => 'available',
                        ]);
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | KEMBALIKAN STOK
                |--------------------------------------------------------------------------
                */

                $book = Book::lockForUpdate()
                    ->find($reservation->book_id);

                if ($book) {
                    $book->increment('stok');
                }

                /*
                |--------------------------------------------------------------------------
                | HAPUS RESERVATION
                |--------------------------------------------------------------------------
                */

                $reservation->delete();
            }

            /*
            |--------------------------------------------------------------------------
            | HAPUS MEMBER
            |--------------------------------------------------------------------------
            |
            | FK cascade akan membersihkan data yang berkaitan
            | dengan member.
            |
            */

            $user = $member->user;

            $member->delete();

            /*
            |--------------------------------------------------------------------------
            | HAPUS USER
            |--------------------------------------------------------------------------
            */

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('members.index')
            ->with(
                'success',
                'Data anggota dan akun pengguna berhasil dihapus.'
            );
    }
}
