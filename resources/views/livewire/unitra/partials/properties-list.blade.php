<div>
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">My Properties</h1>
        <button wire:click="$dispatch('show-add-property')"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
            + Add New Property
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($properties as $property)
        <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden hover:shadow-lg transition duration-300">
            <div class="h-48 bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center cursor-pointer"
                 wire:click="showPropertyRooms({{ $property->id }})">
                <span class="text-white text-2xl font-bold text-center px-2">{{ $property->property_name }}</span>
            </div>
            <div class="p-4">
                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $property->property_name }}</h3>
                <p class="text-gray-600 text-sm mb-4">{{ Str::limit($property->address, 50) }}</p>
                <div class="flex justify-between items-center text-sm text-gray-600 mb-4">
                    <span>{{ $property->rooms->count() }} rooms</span>
                    <span class="px-2 py-1 rounded-full text-xs
                        {{ $property->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ucfirst($property->status) }}
                    </span>
                </div>
                <div class="flex space-x-2">
                    <button wire:click="showPropertyRooms({{ $property->id }})"
                            class="flex-1 bg-blue-600 text-white py-2 px-3 rounded hover:bg-blue-700 transition text-sm">
                        Manage Rooms
                    </button>
                    <button wire:click="$dispatch('show-edit-property', { id: {{ $property->id }} })"
                            class="bg-gray-600 text-white py-2 px-3 rounded hover:bg-gray-700 transition text-sm">
                        Edit
                    </button>
                </div>
            </div>
        </div>
        @endforeach

        @if($properties->isEmpty())
        <div class="col-span-full text-center py-12">
            <div class="bg-white rounded-lg shadow-md border border-gray-200 p-8">
                <p class="text-gray-500 text-lg mb-4">No properties found.</p>
                <button wire:click="$dispatch('show-add-property')"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                    Create Your First Property
                </button>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('livewire:init', () => {
    Livewire.on('show-add-property', () => {
        @this.showSection('add-property');
    });

    Livewire.on('show-edit-property', (data) => {
        @this.showSection('add-property');
        // This would need to be handled by the PropertyForm component
    });
});
</script>
