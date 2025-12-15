<div 
    x-data="{ showModal: false, queueNumber: '' }"
    x-on:ticket-generated.window="
        console.log($event.detail); // 👈 for debugging
        queueNumber = $event.detail.queueNumber;
        showModal = true;
    "
    class="max-w-md mx-auto p-6 space-y-4 border rounded shadow"
>

    <select wire:model="serviceId" class="w-full border text-black bg-white rounded p-2">
        <option value="">Select Service</option>
        @foreach ($services as $service)
            <option value="{{ $service->id }}">{{ $service->name }}</option>
        @endforeach
    </select>

    <button
        wire:click="generate"
        wire:loading.attr="disabled"
        wire:target="generate"
        :disabled="$wire.serviceId == null"
        class="w-full bg-blue-600 text-white py-2 rounded disabled:opacity-50"
    >
        <span wire:loading.remove wire:target="generate">Get Number</span>
        <span wire:loading wire:target="generate">Generating...</span>
    </button>

    <!-- Modal -->
    <div x-show="showModal" 
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        x-transition
    >
        <div class="bg-white rounded-lg p-6 w-80 text-center">
            <h2 class="text-xl font-bold mb-4">Your Queue Number</h2>

            <div class="text-4xl font-bold text-green-700 mb-4"
                x-text="queueNumber">
            </div>

            <button @click="showModal = false"
                    class="bg-blue-600 text-white py-2 px-4 rounded">
                Close
            </button>
        </div>
    </div>

</div>
