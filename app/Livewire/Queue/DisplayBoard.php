<?php

namespace App\Livewire\Queue;

use App\Models\QueueTicket;
use Livewire\Component;

class DisplayBoard extends Component
{
    public function render()
    {
        return view('livewire.queue.display-board', [
            'tickets' => QueueTicket::where('status', 'serving')->get(),
        ]);
    }
}
