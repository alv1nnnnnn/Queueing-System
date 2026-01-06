<?php

namespace App\Livewire\Queue;

use App\Models\QueueTicket;
use Livewire\Component;

class CallNext extends Component
{
    public $windows = [1, 2, 3];
    public $serving = [];
    public $nextNumber = null;
    public $currentTicket = null;

    public function mount()
    {
        $this->loadServing();
    }

    public function loadServing()
    {
        // Load all currently serving tickets
        $this->serving = QueueTicket::where('status', 'serving')
            ->orderBy('called_at', 'desc')
            ->get();
        
        // Set the most recent one as currentTicket
        $this->currentTicket = $this->serving->first();
        
        // Get next waiting ticket
        $nextTicket = QueueTicket::where('status', 'waiting')
            ->orderBy('sequence_number')
            ->first();
        
        $this->nextNumber = $nextTicket?->queue_number;
    }

    public function callNext()
    {
        $ticket = QueueTicket::where('status', 'waiting')
            ->orderBy('sequence_number')
            ->first();

        if (!$ticket) {
            $this->dispatch('alert', ['message' => 'No waiting tickets']);
            return;
        }

        $occupiedWindows = QueueTicket::where('status', 'serving')
            ->pluck('window_number')
            ->toArray();

        $availableWindow = collect($this->windows)
            ->first(fn ($w) => !in_array($w, $occupiedWindows));

        if (!$availableWindow) {
            $this->dispatch('alert', ['message' => 'All windows are occupied']);
            return;
        }

        // Update the ticket
        $ticket->status = 'serving';
        $ticket->called_at = now();
        $ticket->window_number = $availableWindow;
        $ticket->save();

        // Force refresh
        $this->loadServing();
        
        // Dispatch browser event for display updates
        $this->dispatch('ticket-called', [
            'ticket' => $ticket->queue_number,
            'window' => $availableWindow
        ]);
    }

    public function complete($ticketId)
    {
        $ticket = QueueTicket::find($ticketId);
        
        if (!$ticket) {
            $this->dispatch('alert', ['message' => 'Ticket not found']);
            return;
        }

        // Update the ticket
        $ticket->status = 'completed';
        $ticket->completed_at = now();
        $ticket->window_number = null;
        $ticket->save();

        // Force refresh
        $this->loadServing();
        
        $this->dispatch('alert', ['message' => 'Ticket completed']);
    }

    public function render()
    {
        return view('livewire.queue.call-next');
    }
}