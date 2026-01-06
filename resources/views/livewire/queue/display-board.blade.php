<div wire:poll.2s>

    <div class="mb-10 text-center">
        <h2 class="text-[50px] font-bold text-orange-500">
            Now Serving
        </h2>
    </div>

    <div class="grid grid-cols-3 gap-6 text-center">

        @foreach ($windows as $window)
            <div class="border-4 border-orange-400 rounded-lg p-4 bg-blue-500 text-white h-[220px] flex flex-col justify-center">

                <div class="text-xl mb-2">
                    Window {{ $window }}
                </div>

                <div class="text-5xl font-bold">
                    {{ $serving[$window]->queue_number ?? '---' }}
                </div>

            </div>
        @endforeach

    </div>

</div>
