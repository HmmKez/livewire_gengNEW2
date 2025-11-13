<div>
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Dashboard</h1>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6 text-center cursor-pointer hover:shadow-lg transition duration-300"
             wire:click="$dispatch('show-add-property')">
            <div class="text-4xl mb-4">➕</div>
            <h3 class="text-xl font-semibold text-gray-900">Add New Property</h3>
            <p class="text-gray-600 mt-2">Create a new property listing</p>
        </div>

        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6 text-center cursor-pointer hover:shadow-lg transition duration-300"
             wire:click="showSection('my-properties')">
            <div class="text-4xl mb-4">🏠</div>
            <h3 class="text-xl font-semibold text-gray-900">Manage Properties</h3>
            <p class="text-gray-600 mt-2">View and edit your properties</p>
        </div>

        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
            <div class="text-4xl mb-4">📊</div>
            <h3 class="text-xl font-semibold text-gray-900">Overview</h3>
            <p class="text-gray-600 mt-2">{{ $properties->count() }} Properties</p>
            <p class="text-gray-600">{{ $properties->sum(fn($p) => $p->rooms->count()) }} Total Rooms</p>
        </div>
    </div>

    <!-- Recent Properties -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Recent Properties</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($properties->take(6) as $property)
            <div class="border rounded-lg p-4 hover:shadow-md transition duration-300 cursor-pointer"
                 wire:click="showPropertyRooms({{ $property->id }})">
                <h3 class="font-semibold text-gray-900">{{ $property->property_name }}</h3>
                <p class="text-sm text-gray-600">{{ $property->address }}</p>
                <p class="text-sm text-green-600 font-semibold mt-2">
                    {{ $property->rooms->count() }} rooms
                </p>
            </div>
            @endforeach

            @if($properties->isEmpty())
            <div class="col-span-3 text-center py-8">
                <p class="text-gray-500 text-lg mb-4">No properties yet.</p>
                <button wire:click="$dispatch('show-add-property')"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                    Create Your First Property
                </button>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('livewire:init', () => {
    Livewire.on('show-add-property', () => {
        @this.showSection('add-property');
    });
});
</script>
