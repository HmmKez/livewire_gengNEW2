<?php

namespace App\Livewire\Unitra;

use Livewire\Component;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class TenantProfile extends Component
{
    public $user;
    public $properties;
    public $activeSection = 'dashboard';
    public $selectedProperty = null;
    public $isEditingProperty = false;
    public $editingPropertyId = null;
    public $propertyRooms = [];

    public function mount()
    {
        $this->user = Auth::user();
        $this->properties = $this->user->properties()->with('rooms')->get();
    }

    public function showSection($section)
    {
        $this->activeSection = $section;
        $this->selectedProperty = null;
        $this->isEditingProperty = false;
        $this->editingPropertyId = null;
    }

    public function showPropertyRooms($propertyId)
    {
        $this->selectedProperty = Property::with('rooms')->find($propertyId);
        $this->propertyRooms = $this->selectedProperty->rooms;
        $this->activeSection = 'property-rooms';
    }

    public function showAddProperty()
    {
        $this->activeSection = 'add-property';
        $this->isEditingProperty = false;
        $this->editingPropertyId = null;
    }

    public function showEditProperty($propertyId)
    {
        $this->activeSection = 'add-property';
        $this->isEditingProperty = true;
        $this->editingPropertyId = $propertyId;
    }


public function showRenters()
{
    $this->activeSection = 'renters';
    $this->selectedProperty = null;
    $this->isEditingProperty = false;
    $this->editingPropertyId = null;
}

protected $listeners = [
    'property-saved' => 'handlePropertySaved',
    'room-added' => 'handleRoomAdded',
    'go-back' => 'goBack',
    'go-back-to-rooms' => 'goBackToRooms',
    'show-add-property' => 'showAddProperty',
    'show-edit-property' => 'showEditProperty',
    'show-renters' => 'showRenters',
];

    public function handlePropertySaved($propertyId)
    {
        $this->showPropertyRooms($propertyId);
        $this->properties = $this->user->properties()->with('rooms')->get(); // Refresh properties list
    }

    public function handleRoomAdded()
    {
        // Refresh the property rooms if we're on that section
        if ($this->activeSection === 'property-rooms' && $this->selectedProperty) {
            $this->selectedProperty->refresh();
            $this->propertyRooms = $this->selectedProperty->rooms;
        }
        $this->properties = $this->user->properties()->with('rooms')->get(); // Refresh properties list
    }

    public function goBack()
    {
        $this->showSection('my-properties');
    }

    public function goBackToRooms()
    {
        if ($this->selectedProperty) {
            $this->showPropertyRooms($this->selectedProperty->id);
        }
    }

    public function render()
    {
        return view('livewire.unitra.tenant-profile');
    }
}
