<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\User;
use App\Services\LeaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    public function __construct(private LeaseService $leases) {}

    /** Daftar penghuni ditampilkan oleh komponen Livewire TenantTable. */
    public function index()
    {
        return view('tenants.index');
    }

    public function create()
    {
        return view('tenants.form', [
            'tenant' => new User,
            'rooms' => Room::with('property')->orderBy('property_id')->orderBy('number')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + [
            'password' => ['required', 'string', 'min:8'],
            'room_id' => ['required', 'exists:rooms,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'monthly_price' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($data) {
            $tenant = User::create([
                'name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'] ?? null,
                'gender' => $data['gender'] ?? null, 'address' => $data['address'] ?? null,
                'password' => $data['password'], 'role' => 'penghuni',
            ]);

            $this->leases->create([
                'user_id' => $tenant->id, 'room_id' => $data['room_id'],
                'start_date' => $data['start_date'], 'end_date' => $data['end_date'],
                'monthly_price' => $data['monthly_price'],
            ]);
        });

        return redirect()->route('tenants.index')->with('success', 'Penghuni dan masa sewa berhasil ditambahkan.');
    }

    public function show(User $tenant)
    {
        $leases = $tenant->leases()->with('room.property')->orderByDesc('start_date')->get();

        return view('tenants.show', compact('tenant', 'leases'));
    }

    public function edit(User $tenant)
    {
        return view('tenants.form', ['tenant' => $tenant, 'rooms' => collect()]);
    }

    public function update(Request $request, User $tenant)
    {
        $data = $request->validate($this->rules($tenant) + [
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $tenant->update($data);

        return redirect()->route('tenants.index')->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function destroy(User $tenant)
    {
        $hasInvoices = $tenant->leases()->whereHas('invoices')->exists();

        if ($hasInvoices) {
            return back()->with('error', 'Penghuni memiliki riwayat tagihan sehingga tidak dapat dihapus. Nonaktifkan akunnya melalui menu Edit.');
        }

        DB::transaction(function () use ($tenant) {
            $rooms = $tenant->leases()->pluck('room_id')->unique();
            $tenant->delete();
            Room::whereIn('id', $rooms)->get()->each(fn ($r) => $this->leases->syncRoom($r));
        });

        return redirect()->route('tenants.index')->with('success', 'Data penghuni berhasil dihapus.');
    }

    private function rules(?User $tenant = null): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($tenant?->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['required', 'in:laki-laki,perempuan'],
            'address' => ['nullable', 'string', 'max:500'],
        ];
    }
}
