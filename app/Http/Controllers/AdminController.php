<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public static function dashboardData(Request $request): array
    {
        $claims = Claim::count();
        $correctClaims = Claim::where('is_correct', true)->count();

        $stats = [
            'users' => User::count(),
            'banned' => User::whereNotNull('banned_at')->count(),
            'items' => Item::withTrashed()->count(),
            'deleted' => Item::onlyTrashed()->count(),
            'claims' => $claims,
            'wrong_claims' => Claim::where('is_correct', false)->count(),
            'claims_correct' => $correctClaims,
            'accuracy' => $claims > 0 ? round($correctClaims / $claims * 100, 1) : 0,

            'found_open' => Item::where('type', 'found')->where('status', 'open')->count(),
            'found_claimed' => Item::where('type', 'found')->where('status', 'claimed')->count(),
            'found_done' => Item::where('type', 'found')->where('status', 'done')->count(),
            'lost_open' => Item::where('type', 'lost')->where('status', 'open')->count(),
            'lost_done' => Item::where('type', 'lost')->where('status', 'done')->count(),
            'reports_open' => Report::where('status', 'open')->count(),
        ];

        $topLocations = Item::selectRaw('location_id, COUNT(*) as total')
            ->with('location')
            ->groupBy('location_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $reportQuery = Report::with(['item' => function ($q) {
            $q->withTrashed();
        }, 'user'])->latest();

        if ($request->filled('status') && in_array($request->status, ['open', 'resolved', 'rejected'], true)) {
            $reportQuery->where('status', $request->status);
        }

        $reports = $reportQuery->paginate(10, ['*'], 'laporan_page');

        return [
            'stats' => $stats,
            'topLocations' => $topLocations,
            'reports' => $reports,
        ];
    }

    public function index(Request $request)
    {
        $params = $request->only(['status', 'laporan_page']);
        $url = route('postingan.index', $params);
        if ($request->has('status') || $request->has('laporan_page')) {
            $url .= '#laporan-masuk';
        }

        return redirect()->to($url);
    }

    public function users()
    {
        $users = User::withCount(['items', 'claims'])->latest()->paginate(20);

        return view('admin.users', ['title' => 'Kelola Pengguna', 'users' => $users]);
    }

    public function user(Request $request, User $user)
    {
        $user->loadCount(['items', 'claims']);
        $items = $user->items()->withTrashed()->latest()->get();
        $claims = $user->claims()
            ->with(['item' => function ($query) {
                $query->withTrashed();
            }])
            ->latest()
            ->get();

        $backUrl = $this->resolveBackUrl($request, 'back.admin.user.' . $user->id, route('admin.users'), ['/ban', '/unban', '/login', '/register']);

        return view('admin.user', [
            'title' => 'Detail Pengguna',
            'user' => $user,
            'items' => $items,
            'claims' => $claims,
            'backUrl' => $backUrl,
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

        return back()->with('success', 'Postingan berhasil ditutup.');
    }

    public function reopenItem($id)
    {
        $item = Item::withTrashed()->findOrFail($id);

        if ($item->trashed()) {
            $item->restore();
        }

        if ($item->type === 'found' && $item->claims()->where('is_correct', true)->exists()) {
            $item->status = 'claimed';
        } else {
            $item->status = 'open';
        }

        $item->save();

        return back()->with('success', 'Postingan berhasil dibuka kembali.');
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

    public function reports(Request $request)
    {
        return redirect()->to(route('postingan.index', $request->only('status')) . '#laporan-masuk');
    }

    public function updateReport(Request $request, Report $report)
    {
        $data = $request->validate([
            'status' => 'required|in:resolved,rejected',
        ]);

        if ($report->status !== 'open') {
            return back()->with('error', 'Status laporan sudah final dan tidak dapat diubah lagi.');
        }

        $report->status = $data['status'];
        $report->save();

        return back()->with('success', 'Status laporan diperbarui.');
    }
}
