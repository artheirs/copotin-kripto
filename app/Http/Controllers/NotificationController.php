<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        return view('buyer.notifications', [
            'notifications' => $request->user()->notifications()->paginate(20),
        ]);
    }

    /** Membuka notifikasi: ditandai dibaca lalu diarahkan ke halaman tujuannya. */
    public function open(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        $url = $notification->data['url'] ?? route('home');

        // Hanya alamat di aplikasi ini yang boleh dituju.
        return str_starts_with($url, url('/')) ? redirect($url) : redirect()->route('home');
    }

    public function readAll(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('status', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
