<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Room;
use App\Models\User;
use App\Services\LeaseService;
use Illuminate\Http\Request;

class LeaseController extends Controller
{
    public function __construct(private LeaseService $service) {}

    public function index(Request $request)
    {
        $leases = Lease::with('user', 'room.property')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->whereHas('user', fn ($u) => $u->where('name', 'like', "%$s%"))
                ->orWhereHas('room', fn ($r) => $r->where('number', 'like', "%$s%"))))
            ->orderByDesc('start_date')->paginate(10)->withQueryString();

        return view('leases.index', compact('leases'));
    }

    public function create()
    {
        return view('leases.form', $this->formData(new Lease));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'monthly_price' => ['required', 'integer', 'min:0'],
        ]);

        abort_unless(User::where('id', $data['user_id'])->where('role', 'penghuni')->exists(), 422);

        $this->service->create($data);

        return redirect()->route('leases.index')->with('success', 'Masa sewa berhasil dibuat.');
    }

    public function edit(Lease $lease)
    {
        return view('leases.form', $this->formData($lease));
    }

    public function update(Request $request, Lease $lease)
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'monthly_price' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:aktif,selesai,dibatalkan'],
        ]);

        $this->service->update($lease, $data);

        return redirect()->route('leases.index')->with('success', 'Masa sewa berhasil diperbarui.');
    }

    private function formData(Lease $lease): array
    {
        return [
            'lease' => $lease,
            'tenants' => User::where('role', 'penghuni')->orderBy('name')->get(),
            'rooms' => Room::with('property')->orderBy('property_id')->orderBy('number')->get(),
        ];
    }
}
