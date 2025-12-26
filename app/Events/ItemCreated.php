<?php

namespace App\Events;

use App\Models\Item;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class ItemCreated implements ShouldBroadcast
{
    use SerializesModels;

    public Item $item;

    public function __construct(Item $item)
    {
        $this->item = $item;
    }

    public function broadcastOn(): Channel
    {
        return new Channel('items');
    }

    public function broadcastAs(): string
    {
        return 'item.created';
    }
}
