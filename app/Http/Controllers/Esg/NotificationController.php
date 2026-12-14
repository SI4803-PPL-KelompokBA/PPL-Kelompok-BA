<?php

namespace App\Http\Controllers\Esg;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(10);

        $unreadCount = auth()->user()
            ->unreadNotifications()
            ->count();

        return view('esg.notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    public function markAsRead(string $id)
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return redirect()
            ->route('esg.notifications.index')
            ->with('success', 'Notifikasi berhasil ditandai sudah dibaca.');
    }

    public function markAllAsRead()
    {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return redirect()
            ->route('esg.notifications.index')
            ->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }
}
