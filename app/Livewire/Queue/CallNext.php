<?php

namespace App\Livewire\Queue;

use App\Models\QueueTicket;
use App\Models\Service;
use Livewire\Component;

class CallNext extends Component
{
    public $serving;

    public function mount()
    {
        $this->loadServing();
    }

    public function loadServing()
    {
        $this->serving = QueueTicket::where('status', 'serving')->get();
    }

    public function callNext($serviceId)
    {
        $ticket = QueueTicket::where('service_id', $serviceId)
            ->where('status', 'waiting')
            ->orderBy('sequence_number')
            ->first();

        if ($ticket) {
            $ticket->update([
                'status' => 'serving',
                'called_at' => now(),
            ]);

            $this->loadServing(); // Update serving tickets immediately
        }
    }

    public function complete($ticketId)
    {
        $ticket = QueueTicket::find($ticketId);

        if ($ticket) {
            $ticket->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $this->serving = $this->serving->filter(fn ($t) => $t->id !== $ticketId);
        }
    }

    public function render()
    {
        $services = Service::all();

        // Calculate nextNumbers dynamically for each render
        $nextNumbers = $services->mapWithKeys(function ($service) {
            $ticket = QueueTicket::where('service_id', $service->id)
                ->where('status', 'waiting')
                ->orderBy('sequence_number')
                ->first();

            return [$service->id => $ticket ? $ticket->queue_number : null];
        })->toArray();

        return view('livewire.queue.call-next', [
            'services' => $services,
            'serving' => $this->serving,
            'nextNumbers' => $nextNumbers,
        ]);
    }
}
