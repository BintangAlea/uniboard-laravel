<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Menampilkan daftar notifikasi database milik pengguna yang sedang login.
     */
    public function index(): View
    {
        $user = getAuthUser();
        $notifications = $user->notifications()->latest()->paginate(10);

        return view('public.notifications', compact('notifications'));
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(string $id): RedirectResponse
    {
        $user = getAuthUser();
        $notification = $user->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        return redirect()->route('notifications.index')
            ->with('pesan', 'Notifikasi ditandai sudah dibaca.');
    }

    /**
     * Menandai seluruh notifikasi belum terbaca sebagai sudah dibaca.
     */
    public function markAllAsRead(): RedirectResponse
    {
        $user = getAuthUser();
        $user->unreadNotifications->markAsRead();

        return redirect()->route('notifications.index')
            ->with('pesan', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
