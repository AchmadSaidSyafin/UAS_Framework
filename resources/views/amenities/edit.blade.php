@extends('layouts.app')
@section('title', 'Edit Fasilitas')
@section('content')
<div class="card" style="max-width:520px">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('amenities.update', $amenity) }}">
            @csrf @method('PUT')
            <x-field name="name" label="Nama fasilitas" :value="$amenity->name" required />
            <x-field name="icon" label="Ikon Bootstrap" :value="$amenity->icon" placeholder="bi-wifi" />
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('amenities.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection
