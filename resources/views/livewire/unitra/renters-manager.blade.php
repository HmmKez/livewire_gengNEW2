<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Renters Management</h1>
        <button wire:click="showAddForm"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
            + Add New Renter
        </button>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
            <p>{{ session('message') }}</p>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <!-- Add/Edit Renter Form -->
    @if($showForm)
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6 mb-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">
            {{ $editingRenter ? 'Edit Renter' : 'Add New Renter' }}
        </h2>

        <form wire:submit.prevent="saveRenter" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                <input type="text" wire:model="firstname"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('firstname') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                <input type="text" wire:model="lastname"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('lastname') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                <input type="email" wire:model="email"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Contact *</label>
                <input type="text" wire:model="contact"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('contact') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2 flex justify-end space-x-4 pt-4">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                    {{ $editingRenter ? 'Update Renter' : 'Create Renter' }}
                </button>
                <button type="button" wire:click="resetForm"
                        class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Renters List -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                Current Renters ({{ $renters->count() }})
            </h2>

            @if($renters->count() > 0)
                <div class="space-y-6">
                    @foreach($renters as $renter)
                    <div class="border border-gray-200 rounded-lg p-6 bg-white shadow-sm">
                        <!-- Renter Header -->
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">
                                        {{ strtoupper(substr($renter->firstname, 0, 1)) }}{{ strtoupper(substr($renter->lastname, 0, 1)) }}
                                    </span>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900">
                                        {{ $renter->firstname }} {{ $renter->lastname }}
                                    </h3>
                                    <div class="flex space-x-4 text-sm text-gray-600">
                                        <span>📧 {{ $renter->email }}</span>
                                        <span>📞 {{ $renter->contact }}</span>
                                    </div>
                                    <div class="mt-2">
                                        <span class="text-xs px-2 py-1 rounded-full
                                            {{ $renter->rooms->count() > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $renter->rooms->count() }} room(s) assigned
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button wire:click="showEditForm({{ $renter->id }})"
                                        class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition text-sm">
                                    ✏️ Edit
                                </button>
                                <button wire:click="deleteRenter({{ $renter->id }})"
                                        onclick="return confirm('Are you sure you want to delete {{ $renter->firstname }} {{ $renter->lastname }}? This will remove them from all rooms.')"
                                        class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition text-sm">
                                    🗑️ Delete
                                </button>
                            </div>
                        </div>

                        <!-- Assigned Rooms -->
                        <div class="mt-4">
                            <h4 class="font-semibold text-gray-800 mb-3">Assigned Rooms:</h4>
                            @if($renter->rooms->count() > 0)
                                <div class="space-y-3">
                                    @foreach($renter->rooms as $room)
                                    <div class="flex justify-between items-center bg-gray-50 p-4 rounded-lg border">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-3">
                                                <span class="font-medium text-lg">{{ $room->property->property_name }} - Room {{ $room->room_number }}</span>
                                                <span class="text-green-600 font-semibold">₱{{ number_format($room->price, 2) }}/month</span>
                                            </div>
                                            <div class="text-sm text-gray-600 mt-1">
                                                Capacity: {{ $room->capacity }} people •
                                                @if($room->renter_id)
                                                    <span class="text-red-500">Occupied</span>
                                                @else
                                                    <span class="text-green-500">Available</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex items-center space-x-3">
                                            <!-- Rent Status -->
                                            @php
                                                $activeTransaction = $renter->rentalTransactions
                                                    ->where('room_id', $room->id)
                                                    ->where('status', '!=', 'completed')
                                                    ->first();
                                            @endphp
                                            @if($activeTransaction)
                                                <div class="flex items-center space-x-2">
                                                    <span class="text-sm font-medium">Status:</span>
                                                    <select wire:change="updateRentStatus({{ $activeTransaction->id }}, $event.target.value)"
                                                            class="border border-gray-300 rounded px-3 py-1 text-sm font-semibold
                                                                {{ $activeTransaction->status == 'active' ? 'bg-green-100 text-green-800 border-green-300' :
                                                                   ($activeTransaction->status == 'overdue' ? 'bg-red-100 text-red-800 border-red-300' : 'bg-yellow-100 text-yellow-800 border-yellow-300') }}">
                                                        <option value="active" {{ $activeTransaction->status == 'active' ? 'selected' : '' }}>✅ Active</option>
                                                        <option value="overdue" {{ $activeTransaction->status == 'overdue' ? 'selected' : '' }}>⚠️ Overdue</option>
                                                        <option value="completed" {{ $activeTransaction->status == 'completed' ? 'selected' : '' }}>✅ Completed</option>
                                                    </select>
                                                </div>
                                            @endif

                                            <button wire:click="removeFromRoom({{ $renter->id }}, {{ $room->id }})"
                                                    onclick="return confirm('Remove {{ $renter->firstname }} from {{ $room->property->property_name }} - Room {{ $room->room_number }}?')"
                                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition text-sm">
                                                Remove from Room
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="bg-yellow-50 border border-yellow-200 rounded p-4">
                                    <p class="text-yellow-700">No rooms assigned to this renter.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Assign New Room Section -->
                        <div class="mt-4">
                            @if(!isset($showAssignmentForm[$renter->id]) || !$showAssignmentForm[$renter->id])
                                <button wire:click="showAssignmentForm({{ $renter->id }})"
                                        class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition text-sm">
                                    🏠 Assign New Room
                                </button>
                            @else
                                <div class="mt-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                                    <div class="flex justify-between items-center mb-3">
                                        <h4 class="font-semibold text-blue-800">Assign to New Room:</h4>
                                        <button wire:click="hideAssignmentForm({{ $renter->id }})"
                                                class="text-gray-500 hover:text-gray-700 text-sm">
                                            ✕ Cancel
                                        </button>
                                    </div>

                                    @if($availableRooms->count() > 0)
                                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                                            <div>
                                                <select wire:model="selectedRoom" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                                                    <option value="">Select Room</option>
                                                    @foreach($availableRooms as $room)
                                                        <option value="{{ $room->id }}">
                                                            {{ $room->property->property_name }} - Room {{ $room->room_number }} (₱{{ number_format($room->price, 2) }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('selectedRoom') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                            </div>
                                            <div>
                                                <input type="date" wire:model="start_date"
                                                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm"
                                                       placeholder="Start Date"
                                                       min="{{ date('Y-m-d') }}">
                                                @error('start_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                            </div>
                                            <div>
                                                <input type="date" wire:model="end_date"
                                                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm"
                                                       placeholder="End Date"
                                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                                @error('end_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                            </div>
                                            <div>
                                                <button wire:click="assignRoom({{ $renter->id }})"
                                                        class="w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition text-sm font-semibold">
                                                    🏠 Assign Room
                                                </button>
                                            </div>
                                        </div>
                                    @else
                                        <div class="bg-yellow-50 border border-yellow-200 rounded p-3">
                                            <p class="text-yellow-700 text-sm">No available rooms to assign.</p>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="bg-gray-50 rounded-lg p-8">
                        <p class="text-gray-500 text-lg mb-4">No renters found.</p>
                        <p class="text-gray-400 text-sm mb-6">Add your first renter to get started with room assignments.</p>
                        <button wire:click="showAddForm"
                                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                            + Add Your First Renter
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
