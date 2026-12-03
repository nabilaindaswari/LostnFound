<?php

namespace App\Notifications;

use App\Models\Item;
use Illuminate\Notifications\Notification;

class ReportCreatedNotification extends Notification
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
            'type' => 'report',
            'item_id' => $this->item->id,
            'item_name' => $this->item->name,
            'message' => 'Ada laporan baru untuk postingan "'.$this->item->name.'".',
        ];
    }
}
