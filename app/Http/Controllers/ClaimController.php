<?php
//  untuk memverifikasi apakah seseorang itu menjawab pertanyaan dengan benar, 
//  jika iya, maka bisa melihat informasi terkait. 

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

        $result = DB::transaction(function () use ($item, $data) {
            $lockedItem = Item::whereKey($item->id)->lockForUpdate()->first();

            if (! $lockedItem || $lockedItem->type !== 'found') {
                return ['type' => 'error', 'message' => 'Barang ini tidak memiliki fitur klaim.'];
            }
            if ($lockedItem->user_id === auth()->id()) {
                return ['type' => 'error', 'message' => 'Ini laporanmu sendiri.'];
            }
            if (in_array($lockedItem->status, ['done', 'closed'], true)) {
                return ['type' => 'error', 'message' => 'Postingan sudah selesai atau ditutup.'];
            }

            $attempts = Claim::where('item_id', $lockedItem->id)
                ->where('user_id', auth()->id())
                ->count();

            if ($attempts >= 2) {
                return ['type' => 'error', 'message' => 'Percobaan sudah habis.'];
            }

            $count = 0;
            foreach ($data['answers'] as $questionId => $answer) {
                $q = ItemQuestion::where('id', $questionId)->where('item_id', $lockedItem->id)->first();
                if ($q && $answer === $q->correct_option) {
                    $count++;
                }
            }

            $claims = new Claim();
            $claims->item_id = $lockedItem->id;
            $claims->correct_count = $count;
            $claims->is_correct = $count === 4;
            $claims->user_id = Auth::id();
            $claims->save();

            if ($count === 4) {
                if ($lockedItem->status === 'open') {
                    $lockedItem->status = 'claimed';
                    $lockedItem->save();
                }
                $lockedItem->user->notify(new ClaimCorrectNotification($lockedItem));

                return ['type' => 'success', 'item_id' => $lockedItem->id];
            }

            return ['type' => 'error', 'message' => 'Jawaban belum tepat. Sisa percobaan: '.(2 - ($attempts + 1))];
        });

        if ($result['type'] === 'success') {
            return redirect()->route('temuan.show', ['id' => $result['item_id']])->with('success', 'Validasi sukses!');
        }

        return back()->with('error', $result['message']);
    }

}
