<?php

namespace App\Livewire\Unitra;

use Livewire\Component;
use App\Models\Property;

class RoomForm extends Component
{
    public $property;

    // Form fields
    public $room_number;
    public $capacity;
    public $price;

    protected $rules = [
        'room_number' => 'required|string|max:10',
        'capacity' => 'required|integer|min:1|max:50',
        'price' => 'required|numeric|min:0|max:99999999.99',
    ];

    public function mount($property)
    {
        $this->property = $property;
    }

    public function saveRoom()
    {
        $this->validate();

        $this->property->rooms()->create([
            'room_number' => $this->room_number,
            'capacity' => $this->capacity,
            'price' => $this->price,
            'property_id' => $this->property->id,
        ]);

        session()->flash('message', 'Room added successfully!');

        // Reset form
        $this->reset(['room_number', 'capacity', 'price']);

        // Emit event to refresh rooms list
        $this->dispatch('room-added');
    }

    public function render()
    {
        return view('livewire.unitra.components.room-form');
    }
}
