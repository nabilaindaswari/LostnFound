<?php

namespace App\Http\Controllers;

use App\Models\Item;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(15);

        return view('notifications.index', ['title' => 'Notifikasi', 'notifications' => $notifications]);
    }

    public function read($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $item = isset($notification->data['item_id'])
            ? Item::find($notification->data['item_id'])
            : null;

        if ($item) {
            return redirect()->route('postingan.claimers', ['item' => $item->id]);
        }

        return redirect()->route('notifications.index')->with('error', 'Postingan terkait sudah tidak tersedia.');
    }

    public function readAll()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
