<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AmenityController extends Controller
{
    public function index(Request $request)
    {
        $amenities = Amenity::withCount('rooms')
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%$s%"))
            ->orderBy('name')->get();

        return view('amenities.index', compact('amenities'));
    }

    public function store(Request $request)
    {
        Amenity::create($this->validated($request));

        return back()->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Amenity $amenity)
    {
        return view('amenities.edit', compact('amenity'));
    }

    public function update(Request $request, Amenity $amenity)
    {
        $amenity->update($this->validated($request, $amenity));

        return redirect()->route('amenities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Amenity $amenity)
    {
        $amenity->delete(); // baris pivot ikut terhapus (cascade)

        return back()->with('success', 'Fasilitas berhasil dihapus.');
    }

    private function validated(Request $request, ?Amenity $amenity = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('amenities')->ignore($amenity?->id)],
            'icon' => ['nullable', 'string', 'max:50', 'regex:/^bi-[a-z0-9-]+$/'],
        ]);

        $data['icon'] = $data['icon'] ?? 'bi-check-circle';

        return $data;
    }
}
