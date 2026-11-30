<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Item;

class PostinganController extends Controller
{
    public function index()
    {
        $items = item::where('user_id', auth()->id())->latest()->paginate(12);
        return view('postingan.index', ['title' => 'Postingan Saya', 'items' => $items]);
    }
    public function updateStatus(Request $request, Item $item)
    {
        $data = $request->validate(['status' => 'required|in:done,closed']);
        if ($item->user_id !== auth()->id()) {
            return redirect()->route('postingan.index')->with('error', 'Bukan postinganmu.');
        }
        $item->status = $data['status'];
        $item->save();

        return redirect()->route('postingan.index')->with('success', 'Status diperbarui.');
    }
    public function claimers(Item $item)
    {
        if ($item->user_id !== auth()->id()) {
            return redirect()->route('postingan.index')->with('error', 'Bukan postinganmu.');
        }

        $claimers = $item->claims()
            ->where('is_correct', true)
            ->with('user')
            ->latest()
            ->get();

        return view('postingan.claimers', ['title' => 'Daftar Klaim Benar', 'item' => $item, 'claimers' => $claimers]);
    }
}

