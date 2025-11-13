<?php

namespace App\Livewire\Unitra;

use Livewire\Component;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class PropertyForm extends Component
{
    public $isEditing = false;
    public $propertyId = null;

    // Form fields
    public $property_name;
    public $address;
    public $description;
    public $status = 'active';
    public $images;

    protected $rules = [
        'property_name' => 'required|string|max:255',
        'address' => 'required|string',
        'description' => 'required|string',
        'status' => 'required|string|in:active,inactive,maintenance',
    ];

    public function mount($isEditing = false, $propertyId = null)
    {
        $this->isEditing = $isEditing;
        $this->propertyId = $propertyId;

        if ($this->isEditing && $this->propertyId) {
            $this->loadProperty();
        }
    }

    public function loadProperty()
    {
        $property = Property::find($this->propertyId);
        $this->property_name = $property->property_name;
        $this->address = $property->address;
        $this->description = $property->description;
        $this->status = $property->status;
        $this->images = $property->images ? $property->images[0] : null;
    }

    public function saveProperty()
    {
        $this->validate();

        if ($this->isEditing) {
            // Update existing property
            $property = Property::find($this->propertyId);
            $property->update([
                'property_name' => $this->property_name,
                'address' => $this->address,
                'description' => $this->description,
                'status' => $this->status,
                'images' => $this->images ? json_encode([$this->images]) : null,
            ]);
            session()->flash('message', 'Property updated successfully!');
        } else {
            // Create new property
            $property = Auth::user()->properties()->create([
                'property_name' => $this->property_name,
                'address' => $this->address,
                'description' => $this->description,
                'status' => $this->status,
                'images' => $this->images ? json_encode([$this->images]) : null,
            ]);
            session()->flash('message', 'Property created successfully!');
        }

        // Emit event to parent component
        $this->dispatch('property-saved', propertyId: $property->id);
    }

    public function render()
    {
        return view('livewire.unitra.components.property-form');
    }
}
