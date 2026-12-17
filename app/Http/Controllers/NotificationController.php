<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Borrowing;
use App\Models\Member;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(['unread_count' => 0, 'notifications' => []]);
            }
            return redirect()->route('login');
        }

        // Jika request dari AJAX/API navbar dropdown
        if ($request->is('api/*') || $request->expectsJson()) {
            $query = AppNotification::latest();

            if ($user->isAdmin()) {
                $query->where('role', 'admin');
            } else {
                $query->where('user_id', $user->id)->where('role', 'user');
            }

            $unreadCount = (clone $query)->where('is_read', false)->count();
            $notifications = $query->take(15)->get();
            $pendingMembersCount = $user->isAdmin()
                ? Member::whereHas('user', function ($query) {
                    $query->where('role', 'guest');
                })->count()
                : 0;

            $activeBorrowingIds = $user->isAdmin()
                ? Borrowing::query()
                ->whereIn('status', ['dipinjam', 'diperpanjang', 'terlambat'])
                ->whereNull('returned_at')
                ->pluck('id')
                ->map(fn($id) => (string) $id)
                ->all()
                : [];

            $pendingBorrowingNotifications = ($user->isAdmin() && !empty($activeBorrowingIds))
                ? AppNotification::where('role', 'admin')
                ->where('type', 'borrowing_new')
                ->where('is_read', false)
                ->whereRaw("(data->>'borrowing_id')::bigint IN (" . implode(',', array_fill(0, count($activeBorrowingIds), '?')) . ')', $activeBorrowingIds)
                ->pluck('id')
                : collect();
            $pendingReservationsCount = $user->isAdmin()
                ? Reservation::where('status', 'menunggu')->count()
                : 0;

            return response()->json([
                'unread_count' => $unreadCount,
                'notifications' => $notifications,
                'pending_members_count' => $pendingMembersCount,
                'pending_borrowings_count' => $pendingBorrowingNotifications->count(),
                'pending_borrowing_notification_ids' => $pendingBorrowingNotifications,
                'pending_reservations_count' => $pendingReservationsCount,
            ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }

        // Halaman web user notifications
        $tab = $request->query('tab', 'all');
        $baseQuery = AppNotification::where('user_id', $user->id)->where('role', 'user');

        $counts = AppNotification::where('user_id', $user->id)
            ->where('role', 'user')
            ->selectRaw("
                COUNT(*) as total,
                COUNT(CASE WHEN is_read = false THEN 1 END) as unread,
                COUNT(CASE WHEN is_read = true THEN 1 END) as read
            ")
            ->first();

        $totalCount  = (int) ($counts->total ?? 0);
        $unreadCount = (int) ($counts->unread ?? 0);
        $readCount   = (int) ($counts->read ?? 0);

        $query = clone $baseQuery;
        if ($tab === 'unread') {
            $query->where('is_read', false);
        } elseif ($tab === 'read') {
            $query->where('is_read', true);
        }

        // Halaman "lihat semua" menampilkan seluruh riwayat agar pengelompokan tanggal
        // dan penanda bahwa semua notifikasi telah dimuat tetap akurat.
        $notifications = $query->latest()->get();

        $returnPath = $request->query('from');
        $returnPathName = is_string($returnPath) ? parse_url($returnPath, PHP_URL_PATH) : null;
        $validReturnPath = is_string($returnPath)
            && str_starts_with($returnPath, '/')
            && !str_starts_with($returnPath, '//')
            && !parse_url($returnPath, PHP_URL_HOST)
            && !parse_url($returnPath, PHP_URL_SCHEME)
            && $returnPathName !== '/notifications';

        if ($validReturnPath) {
            $returnUrl = url($returnPath);
        } else {
            $returnUrl = url()->previous();
            if (
                parse_url($returnUrl, PHP_URL_HOST) !== $request->getHost()
                || parse_url($returnUrl, PHP_URL_PATH) === '/notifications'
            ) {
                $returnUrl = route('user.dashboard');
            }
        }

        return view('user.notifications', compact('notifications', 'totalCount', 'unreadCount', 'readCount', 'tab', 'returnUrl'));
    }

    public function markAsRead($id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false], 401);
        }

        $notif = AppNotification::findOrFail($id);

        if ($user->isAdmin() && $notif->role === 'admin') {
            $notif->update(['is_read' => true]);
        } elseif ($notif->user_id === $user->id) {
            $notif->update(['is_read' => true]);
        }

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false], 401);
        }

        if ($user->isAdmin()) {
            AppNotification::where('role', 'admin')->update(['is_read' => true]);
        } else {
            AppNotification::where('user_id', $user->id)->where('role', 'user')->update(['is_read' => true]);
        }

        return response()->json(['success' => true]);
    }
}
