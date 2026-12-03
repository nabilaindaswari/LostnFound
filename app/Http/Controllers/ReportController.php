<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Report;
use App\Models\User;
use App\Notifications\ReportCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ReportController extends Controller
{
    private function guardReportable(Item $item)
    {
        $detailRoute = $item->type === 'found' ? 'temuan.show' : 'hilang.show';

        if ($item->user_id === auth()->id()) {
            return redirect()->route($detailRoute, ['id' => $item->id])
                ->with('error', 'Ini laporanmu sendiri.');
        }

        $alreadyReported = Report::where('item_id', $item->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadyReported) {
            return redirect()->route($detailRoute, ['id' => $item->id])
                ->with('error', 'Kamu sudah melaporkan postingan ini.');
        }

        return null;
    }

    public function create(Item $item)
    {
        if ($redirect = $this->guardReportable($item)) {
            return $redirect;
        }

        return view('reports.create', [
            'title' => 'Laporkan Postingan',
            'item' => $item,
        ]);
    }

    public function store(Request $request, Item $item)
    {
        if ($redirect = $this->guardReportable($item)) {
            return $redirect;
        }

        $data = $request->validate([
            'reason' => 'required|in:wrong_info,suspicious,duplicate,other',
            'detail' => 'nullable|required_if:reason,other|string|max:500',
        ]);

        Report::create([
            'item_id' => $item->id,
            'user_id' => auth()->id(),
            'reason' => $data['reason'],
            'detail' => $data['detail'] ?? null,
            'status' => 'open',
        ]);

        $admins = User::where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new ReportCreatedNotification($item));
        }

        $detailRoute = $item->type === 'found' ? 'temuan.show' : 'hilang.show';

        return redirect()->route($detailRoute, ['id' => $item->id])
            ->with('success', 'Laporan berhasil dikirim.');
    }
}
