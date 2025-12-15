<?php

namespace App\Livewire\Queue;

use App\Models\QueueTicket;
use App\Models\Service;
use Livewire\Component;

class GetNumber extends Component
{
    public $serviceId;

    public $ticket;

    // Optional: reset ticket when service changes
    public function updatedServiceId()
    {
        $this->ticket = null;
    }

    public function generate()
    {
        if (! $this->serviceId) {
            return;
        }

        $service = Service::findOrFail($this->serviceId);

        $last = QueueTicket::where('service_id', $service->id)
            ->whereDate('created_at', today())
            ->max('sequence_number');

        $sequence = ($last ?? 0) + 1;

        $this->ticket = QueueTicket::create([
            'service_id' => $service->id,
            'sequence_number' => $sequence,
            'queue_number' => $service->code.str_pad($sequence, 3, '0', STR_PAD_LEFT),
        ]);

        // ✅ IMPORTANT
        $this->dispatch('ticket-generated', queueNumber: $this->ticket->queue_number);
    }

    public function render()
    {
        return view('livewire.queue.get-number', [
            'services' => Service::where('is_active', true)->get(),
        ]);
    }
}
