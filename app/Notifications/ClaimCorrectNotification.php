<?php

namespace App\Notifications;

use App\Models\Item;
use Illuminate\Notifications\Notification;

class ClaimCorrectNotification extends Notification
{
    public function __construct(public Item $item)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'item_id' => $this->item->id,
            'item_name' => $this->item->name,
            'message' => 'Ada yang menjawab benar untuk barang "'.$this->item->name.'".',
        ];
    }
}
