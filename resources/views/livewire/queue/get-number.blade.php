<div
    x-data="{ showModal: false, queueNumber: '' }"
    x-on:ticket-generated.window="
        queueNumber = $event.detail.queueNumber;
        showModal = true;
    "
    class="max-w-md mx-auto p-6 space-y-4 border rounded shadow"
>
    <h2 class="text-xl font-bold text-center">Student Request Form</h2>

    <!-- Student Name -->
     <label class="text-sm">Student Name</label>
    <input type="text" wire:model="student_name"
        placeholder="Student Full Name"
        class="w-full border rounded p-2">
    @error('student_name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror

    <!-- Student ID -->
    <label class="text-sm">Student ID</label>
    <input type="text" wire:model="student_id"
        placeholder="Student ID Number"
        class="w-full border rounded p-2">
    @error('student_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror

    <!-- Date Graduated -->
          <label class="text-sm">Date Graduated</label>
    <input type="date" wire:model="date_graduated"
        class="w-full border rounded p-2">

    <!-- Purpose -->
          <label class="text-sm">Purpose</label>
    <select wire:model="purpose" class="w-full border rounded p-2">
        <option value="">Select Purpose</option>
        <option value="Transcript of Records">Transcript of Records (TOR)</option>
        <option value="Honorable Dismissal">Honorable Dismissal</option>
        <option value="Certificate of Graduation">Certificate of Graduation</option>
        <option value="Others">Others</option>
    </select>
    @error('purpose') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror

    <!-- Submit -->
    <button
        wire:click="generate"
        wire:loading.attr="disabled"
        class="w-full bg-blue-600 text-white py-2 rounded"
    >
        <span wire:loading.remove>Submit & Get Queue Number</span>
        <span wire:loading>Processing...</span>
    </button>

    <!-- Modal -->
    <div x-show="showModal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-80 text-center">
            <h2 class="text-xl font-bold mb-2">Your Queue Number</h2>

            <div class="text-4xl font-bold text-green-700 mb-4"
                x-text="queueNumber"></div>

            <button @click="showModal = false"
                class="bg-blue-600 text-white px-4 py-2 rounded">
                Close
            </button>
        </div>
    </div>
</div>
