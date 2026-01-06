<?php

namespace App\Livewire\Queue;

use App\Models\QueueTicket;
use App\Models\Service;
use Livewire\Component;

class GetNumber extends Component
{
    public $student_name;
    public $student_id;
    public $date_graduated;
    public $purpose;

    public $ticket;

    protected $rules = [
        'student_name'   => 'required|string|max:255',
        'student_id'     => 'required|string|max:50',
        'date_graduated' => 'nullable|date',
        'purpose'        => 'required|string|max:255',
    ];

    public function generate()
    {
        $this->validate();

        $last = QueueTicket::whereDate('created_at', today())
            ->max('sequence_number');

        $sequence = ($last ?? 0) + 1;

        $this->ticket = QueueTicket::create([
            'student_name'    => $this->student_name,
            'student_id'      => $this->student_id,
            'date_graduated'  => $this->date_graduated,
            'purpose'         => $this->purpose,
            'sequence_number' => $sequence,
            'queue_number'    => 'Q' . str_pad($sequence, 3, '0', STR_PAD_LEFT),
        ]);

        // reset form
        $this->reset(['student_name', 'student_id', 'date_graduated', 'purpose']);

        $this->dispatch('ticket-generated', queueNumber: $this->ticket->queue_number);
    }

    public function render()
    {
        return view('livewire.queue.get-number');
    }
}
