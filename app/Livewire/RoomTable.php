<?php

namespace App\Livewire;

use App\Models\Property;
use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;

class RoomTable extends Component
{
    use StaffOnly, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $propertyId = '';
    public string $status = '';

    public function updated($name): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $rooms = Room::with('property', 'amenities', 'activeLease.user')
            ->when($this->search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('number', 'like', "%$s%")->orWhere('type', 'like', "%$s%")))
            ->when($this->propertyId, fn ($q, $p) => $q->where('property_id', $p))
            ->when($this->status, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('property_id')->orderBy('number')
            ->paginate(8);

        return view('livewire.room-table', [
            'rooms' => $rooms,
            'properties' => Property::orderBy('name')->get(['id', 'name']),
        ]);
    }
}
