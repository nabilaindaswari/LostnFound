<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'banned' => User::whereNotNull('banned_at')->count(),
            'items' => Item::withTrashed()->count(),
            'deleted' => Item::onlyTrashed()->count(),
            'claims' => Claim::count(),
            'wrong_claims' => Claim::where('is_correct', false)->count(),
        ];

        return view('admin.index', ['title' => 'Panel Admin', 'stats' => $stats]);
    }

    public function users()
    {
        $users = User::withCount(['items', 'claims'])->latest()->paginate(20);

        return view('admin.users', ['title' => 'Kelola Pengguna', 'users' => $users]);
    }

    public function user(User $user)
    {
        $user->loadCount(['items', 'claims']);
        $items = $user->items()->withTrashed()->latest()->get();
        $claims = $user->claims()
            ->with(['item' => function ($query) {
                $query->withTrashed();
            }])
            ->latest()
            ->get();

        return view('admin.user', [
            'title' => 'Detail Pengguna',
            'user' => $user,
            'items' => $items,
            'claims' => $claims,
        ]);
    }

    public function ban(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa memblokir akun sendiri.');
        }

        $user->banned_at = now();
        $user->save();

        return back()->with('success', 'Pengguna berhasil diblokir.');
    }

    public function unban(User $user)
    {
        $user->banned_at = null;
        $user->save();

        return back()->with('success', 'Blokir pengguna dibuka.');
    }

    public function items()
    {
        $items = Item::withTrashed()
            ->with(['user', 'category', 'location'])
            ->latest()
            ->paginate(20);

        return view('admin.items', ['title' => 'Kelola Postingan', 'items' => $items]);
    }

    public function deleteItem(Item $item)
    {
        $item->status = 'closed';
        $item->save();
        $item->delete();

        return back()->with('success', 'Postingan dihapus dan ditutup.');
    }

    public function suspicious()
    {
        $claims = Claim::where('is_correct', false)
            ->selectRaw('user_id, COUNT(*) as wrong_count')
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('wrong_count')
            ->take(50)
            ->get();

        return view('admin.suspicious', ['title' => 'Aktivitas Mencurigakan', 'claims' => $claims]);
    }
}
