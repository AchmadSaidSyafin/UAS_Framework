<?php

namespace App\Livewire;

use App\Models\Room;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class TenantTable extends Component
{
    use StaffOnly, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $roomId = '';

    public function updated($name): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $tenants = User::where('role', 'penghuni')
            ->with('activeLease.room.property')
            ->when($this->search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")))
            ->when($this->roomId, fn ($q, $r) => $q->whereHas('leases', fn ($l) => $l->where('room_id', $r)->where('status', 'aktif')))
            ->latest()->paginate(10);

        return view('livewire.tenant-table', [
            'tenants' => $tenants,
            'rooms' => Room::with('property:id,name')->orderBy('property_id')->orderBy('number')->get(),
        ]);
    }
}
