<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\ItemPhoto;
use App\Models\ItemQuestion;
use App\Models\Location;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LostItemController extends Controller
{
    public function showCatalog(Request $request)
    {
        $query = Item::where('type', 'lost')->where('status', '!=', 'closed')->with('photos');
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

        match ($request->input('sort')) {
            'oldest' => $query->oldest(),
            'event_newest' => $query->orderByDesc('event_date')->latest(),
            'event_oldest' => $query->orderBy('event_date')->oldest(),
            default => $query->latest(),
        };

        $items = $query->paginate(12);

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
            'photos' => 'nullable|array|max:4',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('items', 'public');
        } else {
            $path = null;
        }
        $photoFiles = $request->file('photos', []);

        $item = DB::transaction(function () use ($data, $path, $photoFiles) {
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

            foreach (array_values($photoFiles) as $order => $photoFile) {
                ItemPhoto::create([
                    'item_id' => $item->id,
                    'path' => $photoFile->store('items', 'public'),
                    'order' => $order + 1,
                ]);
            }

            return $item;
        });
        return redirect()->route('hilang.show', ['id' => $item->id])->with('success', 'Laporan berhasil dibuat');
    }
    public function showCreate(Request $request)
    {
        return view('hilang.create', [
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
            'backUrl' => $this->resolveBackUrl($request, 'back.hilang.create', route('hilang.index'), ['/hilang/create', '/login', '/register']),
        ]);
    }
    public function showid(Request $request, $id)
    {
        $item = Item::where('type', 'lost')->where('status', '!=', 'closed')->with('photos')->findOrFail($id);
        $alreadyReported = $item->reports()->where('user_id', auth()->id())->exists();
        $backUrl = $this->resolveBackUrl($request, 'back.hilang.' . $id, route('hilang.index'), ['/hilang/create', '/lapor/', '/login', '/register']);
        return view('hilang.detail', ['title' => 'Detail Hilang', 'item' => $item, 'alreadyReported' => $alreadyReported, 'backUrl' => $backUrl]);
    }

}