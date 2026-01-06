<div class="space-y-6 max-w-md mx-auto">

    <!-- Call Next Button (NO POLL HERE) -->
    <button
        wire:click="callNext"
        class="bg-blue-600 text-white w-full py-4 rounded text-xl cursor-pointer disabled:bg-gray-400 disabled:cursor-not-allowed"
        @if(!$nextNumber) disabled @endif
    >
        @if($nextNumber)
            Call Next – {{ $nextNumber }}
        @else
            No Waiting
        @endif
    </button>

    <!-- Poll only the serving list -->
    <div wire:poll.2s="loadServing" class="mt-6 space-y-2">
        @forelse ($serving as $ticket)
            <div wire:key="serving-{{ $ticket->id }}" class="border-2 border-blue-600 bg-blue-50 p-4 rounded">
                <div class="text-lg font-bold text-blue-700">
                    Now Serving: {{ $ticket->queue_number }}
                </div>
                <div class="text-sm text-gray-600 mb-2">
                    Window {{ $ticket->window_number }}
                </div>

                <button
                    wire:click="complete({{ $ticket->id }})"
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
                >
                    Mark as Done
                </button>
            </div>
        @empty
            <div class="text-gray-500 text-center py-4">
                No tickets currently being served
            </div>
        @endforelse
    </div>

</div>