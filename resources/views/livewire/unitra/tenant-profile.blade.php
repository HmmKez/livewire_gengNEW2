@section('title', 'Tenant Dashboard')

<div class="min-h-screen bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        @include('livewire.unitra.partials.sidebar')

        <!-- Main Content Area -->
        <div class="flex-1 p-6">
            <!-- Dashboard Section -->
            @if($activeSection === 'dashboard')
                @include('livewire.unitra.partials.dashboard')
            @endif

            <!-- Properties List Section -->
            @if($activeSection === 'my-properties')
                @include('livewire.unitra.partials.properties-list')
            @endif

            <!-- Add/Edit Property Section -->
            @if($activeSection === 'add-property')
                <livewire:unitra.property-form
                    :isEditing="$isEditingProperty ?? false"
                    :propertyId="$editingPropertyId ?? null"
                    key="property-form-{{ $editingPropertyId ?? 'new' }}" />
            @endif

            <!-- Property Rooms Section -->
            @if($activeSection === 'property-rooms' && $selectedProperty)
                @include('livewire.unitra.partials.property-rooms')
            @endif

            <!-- Add Room Section -->
            @if($activeSection === 'add-room' && $selectedProperty)
                <livewire:unitra.room-form
                    :property="$selectedProperty"
                    key="room-form-{{ $selectedProperty->id }}" />
            @endif

            <!-- Renters Management Section -->
            @if($activeSection === 'renters')
                <livewire:unitra.renters-manager key="renters-manager" />
            @endif
        </div>
    </div>
</div>
