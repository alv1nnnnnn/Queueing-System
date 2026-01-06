<?php

namespace App\Livewire\Queue;

use App\Models\QueueTicket;
use Livewire\Component;

class DisplayBoard extends Component
{
    public function render()
    {
        $windows = [1, 2, 3];

        $serving = QueueTicket::where('status', 'serving')
            ->get()
            ->keyBy('window_number');

        return view('livewire.queue.display-board', [
            'windows' => $windows,
            'serving' => $serving,
        ]);
    }
}
