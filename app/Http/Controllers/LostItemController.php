<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\ItemQuestion;
use App\Models\Location;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LostItemController extends Controller
{
    public function showCatalog(Request $request)
    {
        $query = Item::where('type', 'lost');
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')->orWhere('description', 'like', '%' . $request->q . '%');

            });
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $items = $query->latest()->paginate(12);

        return view('hilang.index', [
            'title' => 'Barang Hilang',
            'items' => $items,
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }
    public function createHilang(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'description' => 'required|max:500',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'location_detail' => 'nullable|max:500',
            'event_date' => 'required|date|before_or_equal:today',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('items', 'public');
        } else {
            $path = null;
        }

        $item = DB::transaction(function () use ($data, $path) {
            $item = Item::create([
                'type' => 'lost',
                'user_id' => auth()->id(),
                'category_id' => $data['category_id'],
                'location_id' => $data['location_id'],
                'name' => $data['name'],
                'description' => $data['description'],
                'location_detail' => $data['location_detail'] ?? null,
                'event_date' => $data['event_date'],
                'photo' => $path, //ini kalo gapake foto gmn? 

            ]);
            return $item;
        });
        return redirect()->route('hilang.show', ['id' => $item->id])->with('success', 'Laporan berhasil dibuat');
    }
    public function showCreate()
    {
        return view('hilang.create', [
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }
    public function showid($id)
    {
        $item = Item::where('type', 'lost')->findOrFail($id);
        return view('hilang.detail', ['title' => 'Detail Hilang', 'item' => $item]);
    }

}