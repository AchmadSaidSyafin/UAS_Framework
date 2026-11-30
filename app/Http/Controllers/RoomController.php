<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use App\Models\Property;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    /** Daftar kamar ditampilkan oleh komponen Livewire RoomTable. */
    public function index()
    {
        return view('rooms.index');
    }

    public function create()
    {
        return view('rooms.form', $this->formData(new Room));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $amenities = $data['amenities'] ?? [];
        unset($data['amenities']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('rooms', 'public');
        }

        $room = Room::create($data + ['status' => 'kosong']);
        $room->amenities()->sync($amenities);

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        return view('rooms.form', $this->formData($room));
    }

    public function update(Request $request, Room $room)
    {
        $data = $this->validated($request, $room);
        $amenities = $data['amenities'] ?? [];
        unset($data['amenities']);

        if ($request->hasFile('photo')) {
            if ($room->photo) {
                Storage::disk('public')->delete($room->photo);
            }
            $data['photo'] = $request->file('photo')->store('rooms', 'public');
        }

        // Status kamar dikelola otomatis dari masa sewa, bukan dari form.
        $room->update($data);
        $room->amenities()->sync($amenities);

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->leases()->exists()) {
            return back()->with('error', 'Kamar tidak dapat dihapus karena memiliki riwayat masa sewa.');
        }

        if ($room->photo) {
            Storage::disk('public')->delete($room->photo);
        }
        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }

    private function formData(Room $room): array
    {
        return [
            'room' => $room,
            'properties' => Property::orderBy('name')->get(),
            'amenities' => Amenity::orderBy('name')->get(),
            'selected' => $room->exists ? $room->amenities->pluck('id')->all() : [],
        ];
    }

    private function validated(Request $request, ?Room $room = null): array
    {
        return $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'number' => ['required', 'string', 'max:20',
                Rule::unique('rooms')->where('property_id', $request->property_id)->ignore($room?->id)],
            'type' => ['required', 'string', 'max:50'],
            'price' => ['required', 'integer', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'size' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['exists:amenities,id'],
        ]);
    }
}
