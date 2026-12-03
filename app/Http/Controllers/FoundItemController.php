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

class FoundItemController extends Controller
{
    public function showCatalog(Request $request)
    {
        $query = Item::where('type', 'found')->where('status', '!=', 'closed');
        if($request->filled('q')){
            $query->where(function($q) use ($request){
                $q->where('name', 'like', '%' . $request->q . '%')->orWhere('description', 'like', '%' . $request->q . '%');

            });
        }
        if($request->filled('category_id')){
            $query->where('category_id', $request->category_id);
        }
        if($request->filled('location_id')){
            $query->where('location_id', $request->location_id);
        }
        if($request->filled('status')){
            $query->where('status', $request->status);
        }

        match ($request->input('sort')) {
            'oldest' => $query->oldest(),
            'event_newest' => $query->orderByDesc('event_date')->latest(),
            'event_oldest' => $query->orderBy('event_date')->oldest(),
            default => $query->latest(),
        };

        $items = $query->paginate(12);

        return view('temuan.index', [
            'title' => 'Barang Temuan',
            'items' => $items,
            'categories' =>Category::orderBy('name')->get(),
            'locations' =>Location::orderBy('name')->get(),
        ]);

    }
        public function createTemuan(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'description' => 'required|max:500',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'location_detail' => 'nullable|max:500',
            'event_date' => 'required|date|before_or_equal:today',
            'kept_by' => 'required|max:100',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'photos' => 'nullable|array|max:4',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'questions' => 'required|array|size:4',
            'questions.*.question' => 'required|string|max:255',
            'questions.*.option_a' => 'required|string|max:255',
            'questions.*.option_b' => 'required|string|max:255',
            'questions.*.option_c' => 'required|string|max:255',
            'questions.*.correct_option' => 'required|in:a,b,c',
        ]);

        $path = $request->file('photo')->store('items', 'public');
        $photoFiles = $request->file('photos', []);
        $item = DB::transaction(function () use ($data, $path, $photoFiles) {
            $item = Item::create([
                'type' => 'found',
                'user_id' => auth()->id(),
                'category_id' => $data['category_id'],
                'location_id' => $data['location_id'],
                'name' => $data['name'],
                'description' => $data['description'],
                'location_detail' => $data['location_detail'] ?? null,
                'event_date' => $data['event_date'],
                'kept_by' => $data['kept_by'],
                'photo' => $path,

                // 'status' => $data['status'],
            ]);

            foreach (array_values($photoFiles) as $order => $photoFile) {
                ItemPhoto::create([
                    'item_id' => $item->id,
                    'path' => $photoFile->store('items', 'public'),
                    'order' => $order + 1,
                ]);
            }

            foreach ($data['questions'] as $order => $q) {
                ItemQuestion::create([
                    'item_id' => $item->id,
                    'order' => $order + 1,
                    'question' => $q['question'],
                    'option_a' => $q['option_a'],
                    'option_b' => $q['option_b'],
                    'option_c' => $q['option_c'],
                    'correct_option' => $q['correct_option'],
                ]);

            }
            return $item;
        });
        return redirect()->route('temuan.show', ['id' => $item->id])->with('success', 'Laporan berhasil dibuat');
    }
    public function showCreate(Request $request)
    {
        return view('temuan.create', [
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
            'backUrl' => $this->resolveBackUrl($request, 'back.temuan.create', route('temuan.index'), ['/temuan/create', '/login', '/register']),
        ]);
    }
    public function showid(Request $request, $id)
    {   
        $item = Item::where('type', 'found')->where('status', '!=', 'closed')->with('photos')->findOrFail($id);
        $attempts = $item->claims()->where('user_id', auth()->id())->count();
        $claimbenar = $item->claims()->where('user_id', auth()->id())->where('is_correct', true)->exists();
        $alreadyReported = $item->reports()->where('user_id', auth()->id())->exists();
        $backUrl = $this->resolveBackUrl($request, 'back.temuan.' . $id, route('temuan.index'), ['/temuan/create', '/lapor/', '/claim/', '/login', '/register']);
        return view('temuan.detail', ['title' => 'Detail Temuan', 'item' => $item, 'attempts' => $attempts, 'claimBenar' => $claimbenar, 'alreadyReported' => $alreadyReported, 'backUrl' => $backUrl]);
    }
}