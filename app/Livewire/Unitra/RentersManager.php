<?php

namespace App\Livewire\Unitra;

use Livewire\Component;
use App\Models\Renter;
use App\Models\Room;
use App\Models\RentalTransaction;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\Auth;

class RentersManager extends Component
{
    public $renters;
    public $availableRooms;
    public $showForm = false;
    public $editingRenter = null;
    public $showAssignmentForm = [];

    // Form fields
    public $firstname = '';
    public $lastname = '';
    public $email = '';
    public $contact = '';
    public $selectedRoom = '';
    public $start_date = '';
    public $end_date = '';
    public $payment_method = '';

    protected $rules = [
        'firstname' => 'required|string|max:50',
        'lastname' => 'required|string|max:50',
        'email' => 'required|email|unique:renters,email',
        'contact' => 'required|string|max:20',
    ];

    public function mount()
    {
        $this->loadRenters();
        $this->loadAvailableRooms();
    }

    public function loadRenters()
    {
        // Get all renters that are assigned to rooms in the user's properties
        $this->renters = Renter::whereHas('rooms.property', function($query) {
            $query->where('user_id', Auth::id());
        })->with([
            'rooms.property',
            'rentalTransactions' => function($query) {
                $query->where('status', '!=', 'completed')->latest();
            }
        ])->get();

        // Also load renters that don't have rooms yet but belong to this user's properties
        $rentersWithoutRooms = Renter::whereDoesntHave('rooms')
            ->orWhereHas('rooms.property', function($query) {
                $query->where('user_id', Auth::id());
            })
            ->get();

        // Merge both collections and remove duplicates
        $this->renters = $this->renters->merge($rentersWithoutRooms)->unique('id');
    }

    public function loadAvailableRooms()
    {
        // Get available rooms from user's properties
        $this->availableRooms = Room::whereHas('property', function($query) {
            $query->where('user_id', Auth::id());
        })->whereNull('renter_id')->with('property')->get();
    }

    public function showAddForm()
    {
        $this->resetForm();
        $this->showForm = true;
        $this->editingRenter = null;
    }

    public function showEditForm($renterId)
    {
        $renter = Renter::findOrFail($renterId);
        $this->firstname = $renter->firstname;
        $this->lastname = $renter->lastname;
        $this->email = $renter->email;
        $this->contact = $renter->contact;

        $this->showForm = true;
        $this->editingRenter = $renterId;

        // Remove unique validation for email when editing
        $this->rules['email'] = 'required|email|unique:renters,email,' . $renterId;
    }

    public function saveRenter()
    {
        $this->validate();

        try {
            if ($this->editingRenter) {
                // Update existing renter
                $renter = Renter::findOrFail($this->editingRenter);
                $renter->update([
                    'firstname' => $this->firstname,
                    'lastname' => $this->lastname,
                    'email' => $this->email,
                    'contact' => $this->contact,
                ]);
                session()->flash('message', 'Renter updated successfully!');
            } else {
                // Create new renter
                $renter = Renter::create([
                    'firstname' => $this->firstname,
                    'lastname' => $this->lastname,
                    'email' => $this->email,
                    'contact' => $this->contact,
                ]);
                session()->flash('message', 'Renter created successfully!');
            }

            $this->resetForm();
            $this->loadRenters(); // Refresh the list

        } catch (\Exception $e) {
            session()->flash('error', 'Error saving renter: ' . $e->getMessage());
        }
    }

    public function assignRoom($renterId)
    {
        $this->validate([
            'selectedRoom' => 'required|exists:rooms,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        try {
            $room = Room::findOrFail($this->selectedRoom);
            $renter = Renter::findOrFail($renterId);

            // Check if room is still available
            if ($room->renter_id !== null) {
                session()->flash('error', 'This room is no longer available.');
                $this->loadAvailableRooms();
                return;
            }

            // Get a payment method (use first available or create default)
            $paymentMethod = PaymentMethod::first();
            if (!$paymentMethod) {
                $paymentMethod = PaymentMethod::create([
                    'method_name' => 'Cash',
                    'status' => 'active'
                ]);
            }

            // Create rental transaction
            $rentalTransaction = RentalTransaction::create([
                'user_id' => Auth::id(),
                'renter_id' => $renterId,
                'room_id' => $this->selectedRoom,
                'paymethod_id' => $paymentMethod->id,
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'total_amount' => $room->price,
                'status' => 'active',
            ]);

            // Assign renter to room
            $room->update(['renter_id' => $renterId]);

            session()->flash('message', 'Room assigned successfully!');
            $this->reset(['selectedRoom', 'start_date', 'end_date']);
            $this->hideAssignmentForm($renterId);
            $this->loadRenters();
            $this->loadAvailableRooms();

        } catch (\Exception $e) {
            session()->flash('error', 'Error assigning room: ' . $e->getMessage());
        }
    }

    public function removeFromRoom($renterId, $roomId)
    {
        try {
            $room = Room::findOrFail($roomId);

            // Verify the room belongs to the user's properties
            if ($room->property->user_id !== Auth::id()) {
                session()->flash('error', 'Unauthorized action.');
                return;
            }

            $room->update(['renter_id' => null]);

            // Update rental transaction status to completed
            RentalTransaction::where('renter_id', $renterId)
                ->where('room_id', $roomId)
                ->where('status', 'active')
                ->update(['status' => 'completed']);

            session()->flash('message', 'Renter removed from room successfully!');
            $this->loadRenters();
            $this->loadAvailableRooms();

        } catch (\Exception $e) {
            session()->flash('error', 'Error removing renter from room: ' . $e->getMessage());
        }
    }

    public function updateRentStatus($transactionId, $status)
    {
        try {
            $transaction = RentalTransaction::findOrFail($transactionId);

            // Verify the transaction belongs to the user
            if ($transaction->user_id !== Auth::id()) {
                session()->flash('error', 'Unauthorized action.');
                return;
            }

            $transaction->update(['status' => $status]);
            session()->flash('message', 'Rent status updated successfully!');
            $this->loadRenters();

        } catch (\Exception $e) {
            session()->flash('error', 'Error updating rent status: ' . $e->getMessage());
        }
    }

    public function deleteRenter($renterId)
    {
        try {
            $renter = Renter::findOrFail($renterId);

            // Remove renter from all rooms first (only from user's properties)
            Room::where('renter_id', $renterId)
                ->whereHas('property', function($query) {
                    $query->where('user_id', Auth::id());
                })
                ->update(['renter_id' => null]);

            // Update rental transactions
            RentalTransaction::where('renter_id', $renterId)
                ->where('user_id', Auth::id())
                ->update(['status' => 'completed']);

            $renter->delete();

            session()->flash('message', 'Renter deleted successfully!');
            $this->loadRenters();
            $this->loadAvailableRooms();

        } catch (\Exception $e) {
            session()->flash('error', 'Error deleting renter: ' . $e->getMessage());
        }
    }

    public function showAssignmentForm($renterId)
    {
        $this->showAssignmentForm[$renterId] = true;
        $this->reset(['selectedRoom', 'start_date', 'end_date']);
    }

    public function hideAssignmentForm($renterId)
    {
        $this->showAssignmentForm[$renterId] = false;
    }

    public function resetForm()
    {
        $this->reset(['firstname', 'lastname', 'email', 'contact', 'selectedRoom', 'start_date', 'end_date']);
        $this->rules['email'] = 'required|email|unique:renters,email';
        $this->showForm = false;
        $this->editingRenter = null;
        $this->showAssignmentForm = [];
    }

    // Refresh data when component is refreshed
    public function refreshData()
    {
        $this->loadRenters();
        $this->loadAvailableRooms();
    }

    // Listen for events from other components
    protected $listeners = [
        'refreshRenters' => 'refreshData',
        'roomAssigned' => 'refreshData',
        'renterAdded' => 'refreshData',
    ];

    public function render()
    {
        return view('livewire.unitra.renters-manager');
    }
}
