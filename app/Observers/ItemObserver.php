<?php

namespace App\Observers;

use App\Models\Item;
use App\Events\ItemCreated;
use Illuminate\Support\Facades\Log;

class ItemObserver
{
    /**
     * Handle the Item "created" event.
     */
    public function created(Item $item): void
    {
        if ($item->item_type_id == 4565) {
        event(new ItemCreated($item));
        \Log::info('تم إنشاء صنف جديد مع الشرط');
    } else {
        \Log::info('تم إنشاء صنف جديد بدون الشرط، لم يتم بثه');
    }

}

    /**
     * Handle the Item "updated" event.
     */
    public function updated(Item $item): void
    {
    }

    /**
     * Handle the Item "deleted" event.
     */
    public function deleted(Item $item): void
    {
        //
    }

    /**
     * Handle the Item "restored" event.
     */
    public function restored(Item $item): void
    {
        //
    }

    /**
     * Handle the Item "force deleted" event.
     */
    public function forceDeleted(Item $item): void
    {
        //
    }
}
