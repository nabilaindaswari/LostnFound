<?php
//  untuk memverifikasi apakah seseorang itu menjawab pertanyaan dengan benar, 
//  jika iya, maka bisa melihat informasi terkait. 

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\ItemQuestion;
use App\Models\Item;
use App\Models\Claim;
use App\Notifications\ClaimCorrectNotification;

class ClaimController extends Controller
{
    // function yang dibuat:
    // menerima form dari question, pengecekan jawaban, menyerahkan claim ke user 
    // menampilkan informasi,notifikasi, dan refresh/back ke halaman detail dari item ke user yang menerima claim 

    // pengecekan jawaban, menerima form dari question, outputnya menyimpaan di claim dan di item
    public function store(Request $request, Item $item)
    {
        $data = $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'required|in:a,b,c'
        ]);

        if ($item->user_id === auth()->id()) {
            return back()->with('error', 'Ini laporanmu sendiri.');
        }
        if (in_array($item->status, ['done', 'closed'], true)) {
            return back()->with('error', 'Postingan sudah ditutup.');
        }
        $attempts = Claim::where('item_id', $item->id)
            ->where('user_id', auth()->id())
            ->count();

        if ($attempts >= 2) {
            return back()->with('error', 'Percobaan sudah habis.');
        }

        $count = 0;
        foreach ($data['answers'] as $questionId => $answer) {
            $q = ItemQuestion::where('id', $questionId)->where('item_id', $item->id)->first();
            if ($q && $answer === $q->correct_option) {
                $count++;
            }
        }
        if ($count === 4) {
            $claims = new Claim();
            $item = Item::find($item->id); //objek dengan dengan id itemId
            $item->status = 'claimed';
            $claims->item_id = $item->id;
            $claims->correct_count = $count;
            $claims->is_correct = true;
            $claims->user_id = Auth::id();
            $item->save();
            $claims->save();
            $item->user->notify(new ClaimCorrectNotification($item));
            return redirect()->route('temuan.show', ['id' => $item->id])->with('success', 'Validasi sukses!');
        }
        else{
            $claims = new Claim();
            $claims->item_id = $item->id;
            $claims->correct_count = $count;
            $claims->is_correct = false;
            $claims->user_id = Auth::id();
            $claims->save();
            return back()->with('error', 'Jawaban belum tepat. Sisa percobaan: '.(2-($attempts+1)));
        }
    }

}
