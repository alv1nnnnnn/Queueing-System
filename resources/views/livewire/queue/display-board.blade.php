<div class="grid grid-cols-3 gap-6 text-center text-4xl font-bold" wire:poll.2s>
    @foreach ($tickets as $ticket)
        <div class="flex items-center justify-center border border-black rounded w-auto h-[200px]">
            {{ $ticket->queue_number }}
        </div>
    @endforeach
</div>
