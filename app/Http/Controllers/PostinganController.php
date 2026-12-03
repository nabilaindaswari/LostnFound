<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Claim;

class PostinganController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Dua daftar memakai nama halaman berbeda supaya pagination tidak saling menggeser.
        $items = Item::withTrashed()->where('user_id', $user->id)->latest()->paginate(12, ['*'], 'postingan_page');

        $attemptNumber = [];
        $claims = null;
        $adminData = ['stats' => null, 'topLocations' => collect(), 'reports' => null];

        if ($user->isAdmin()) {
            $adminData = AdminController::dashboardData($request);
        } else {
            $orderedClaims = Claim::where('user_id', $user->id)
                ->orderBy('id')
                ->get(['id', 'item_id']);

            $counters = [];
            foreach ($orderedClaims as $orderedClaim) {
                $counters[$orderedClaim->item_id] = ($counters[$orderedClaim->item_id] ?? 0) + 1;
                $attemptNumber[$orderedClaim->id] = $counters[$orderedClaim->item_id];
            }

            $claims = Claim::where('user_id', $user->id)
                ->with(['item' => function ($query) {
                    $query->withTrashed()->with(['category', 'location']);
                }])
                ->latest()
                ->paginate(12, ['*'], 'klaim_page');
        }

        return view('postingan.index', [
            'title' => 'Profil Saya',
            'items' => $items,
            'claims' => $claims,
            'attemptNumber' => $attemptNumber,
            'stats' => $adminData['stats'],
            'topLocations' => $adminData['topLocations'],
            'reports' => $adminData['reports'],
        ]);
    }
    public function updateStatus(Request $request, Item $item)
    {
        $data = $request->validate(['status' => 'required|in:done']);
        if ($item->user_id !== auth()->id()) {
            return redirect()->route('postingan.index')->with('error', 'Bukan postinganmu.');
        }
        if (in_array($item->status, ['done', 'closed'], true)) {
            return redirect()->route('postingan.index')->with('error', 'Status postingan sudah dikunci dan tidak dapat diubah lagi.');
        }
        $item->status = $data['status'];
        $item->save();

        return redirect()->route('postingan.index')->with('success', 'Postingan ditandai selesai.');
    }
    public function claimers(Request $request, Item $item)
    {
        if ($item->user_id !== auth()->id()) {
            return redirect()->route('postingan.index')->with('error', 'Bukan postinganmu.');
        }

        $claimers = $item->claims()
            ->where('is_correct', true)
            ->with('user')
            ->latest()
            ->get();

        $backUrl = $this->resolveBackUrl($request, 'back.claimers.' . $item->id, route('postingan.index'), ['/login', '/register']);

        return view('postingan.claimers', ['title' => 'Daftar Klaim Benar', 'item' => $item, 'claimers' => $claimers, 'backUrl' => $backUrl]);
    }
}

