<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $properties = Property::withCount('rooms')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%$s%")->orWhere('address', 'like', "%$s%")))
            ->latest()->paginate(9)->withQueryString();

        return view('properties.index', compact('properties'));
    }

    public function create()
    {
        return view('properties.form', ['property' => new Property]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('properties', 'public');
        }

        Property::create($data);

        return redirect()->route('properties.index')->with('success', 'Properti berhasil ditambahkan.');
    }

    public function edit(Property $property)
    {
        return view('properties.form', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            if ($property->photo) {
                Storage::disk('public')->delete($property->photo);
            }
            $data['photo'] = $request->file('photo')->store('properties', 'public');
        }

        $property->update($data);

        return redirect()->route('properties.index')->with('success', 'Properti berhasil diperbarui.');
    }

    public function destroy(Property $property)
    {
        if ($property->rooms()->whereHas('leases')->exists()) {
            return back()->with('error', 'Properti tidak dapat dihapus karena kamarnya memiliki riwayat masa sewa.');
        }

        if ($property->photo) {
            Storage::disk('public')->delete($property->photo);
        }
        $property->delete();

        return redirect()->route('properties.index')->with('success', 'Properti berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:20'],
            'extra_info' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
