<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
        <!-- Back Button -->
        <div class="mb-6">
            <button wire:click="$dispatch('go-back-to-rooms')"
                    class="flex items-center text-blue-600 hover:text-blue-800 transition duration-200">
                <span class="text-lg">←</span>
                <span class="ml-2 font-medium">Back to Rooms</span>
            </button>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-6">Add Room to {{ $property->property_name }}</h1>

        @if (session()->has('message'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                <p>{{ session('message') }}</p>
            </div>
        @endif

        <form wire:submit.prevent="saveRoom" class="space-y-6">
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Room Number *</label>
                    <input type="text" wire:model="room_number"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('room_number') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Capacity *</label>
                    <input type="number" wire:model="capacity" min="1" max="50"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('capacity') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Price per Month *</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-500">₱</span>
                        <input type="number" wire:model="price" step="0.01" min="0"
                               class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    @error('price') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-4 pt-6 border-t">
                <button type="submit"
                        class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                    Add Room
                </button>
                <button type="button" wire:click="$dispatch('go-back-to-rooms')"
                        class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
