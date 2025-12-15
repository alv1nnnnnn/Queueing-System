<div wire:poll.2s>
<div class="space-y-6">

    @foreach ($services as $service)
        <button
            wire:click="callNext({{ $service->id }})"
            class="bg-green-600 text-white w-auto h-[100px] px-4 py-2 rounded items-center justify-center"
        >
            <span class="flex">Call Next – {{ $service->name }}</span>
            @if(isset($nextNumbers[$service->id]) && $nextNumbers[$service->id])
                <span class="text-sm font-bold mt-2">
                    Next: {{ $nextNumbers[$service->id] }}
                </span>
            @else
                <span class="text-sm mt-2 text-gray-300">No Waiting</span>
            @endif
        </button>
    @endforeach

    <div class="mt-6 space-y-2">
        @foreach ($serving as $ticket)
            <div class="border p-3 flex justify-between items-center">
                <span
                    wire:click="complete({{ $ticket->id }})"
                    class="cursor-pointer hover:text-green-600 font-bold"
                    title="Click to mark as done"
                >
                    {{ $ticket->queue_number }}
                </span>

                <button
                    wire:click="complete({{ $ticket->id }})"
                    class="text-sm bg-blue-500 text-white px-2 rounded"
                >
                    Mark as Done
                </button>
            </div>
        @endforeach
    </div>

</div>
</div>