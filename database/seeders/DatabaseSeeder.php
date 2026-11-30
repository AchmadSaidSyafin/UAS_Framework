<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use App\Services\InvoiceService;
use App\Services\LeaseService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin pertama (ganti kata sandi setelah login pertama!)
        User::updateOrCreate(['email' => 'admin@greenstay.test'], [
            'name' => 'Pemilik GreenStay', 'role' => 'admin', 'password' => 'password123',
            'phone' => '081200000001',
        ]);

        // Fasilitas standar
        foreach ([
            ['WiFi', 'bi-wifi'], ['AC', 'bi-snow'], ['Kamar Mandi Dalam', 'bi-droplet'],
            ['Kasur', 'bi-moon-stars'], ['Lemari', 'bi-archive'], ['Meja Belajar', 'bi-journal-text'],
            ['Parkir', 'bi-car-front'], ['Dapur Bersama', 'bi-cup-hot'],
        ] as [$name, $icon]) {
            Amenity::firstOrCreate(['name' => $name], ['icon' => $icon]);
        }

        // Data contoh (hanya jika DEMO_DATA=true atau database masih kosong)
        if (Property::count() > 0 || ! filter_var(env('DEMO_DATA', true), FILTER_VALIDATE_BOOL)) {
            return;
        }

        User::create([
            'name' => 'Rina Pengelola', 'email' => 'pengelola@greenstay.test',
            'role' => 'pengelola', 'password' => 'password123', 'phone' => '081200000002',
        ]);

        $property = Property::create([
            'name' => 'GreenStay Residence', 'address' => 'Jl. Contoh No. 10, Samarinda',
            'description' => 'Kos nyaman dekat kampus dan pusat kota.', 'phone' => '081200000003',
        ]);

        $amenityIds = Amenity::pluck('id', 'name');
        foreach ([['101', 'Standar', 900000, '3x3 m'], ['102', 'Standar', 900000, '3x3 m'],
                  ['201', 'Deluxe', 1400000, '4x4 m'], ['202', 'Deluxe', 1400000, '4x4 m']] as [$no, $type, $price, $size]) {
            $room = Room::create([
                'property_id' => $property->id, 'number' => $no, 'type' => $type,
                'price' => $price, 'capacity' => 1, 'size' => $size, 'status' => 'kosong',
            ]);
            $room->amenities()->sync($type === 'Deluxe'
                ? $amenityIds->values()->all()
                : [$amenityIds['WiFi'], $amenityIds['Kasur'], $amenityIds['Lemari'], $amenityIds['Parkir']]);
        }

        $tenant = User::create([
            'name' => 'Budi Penghuni', 'email' => 'penghuni@greenstay.test', 'role' => 'penghuni',
            'password' => 'password123', 'gender' => 'laki-laki', 'phone' => '081200000004',
            'address' => 'Balikpapan',
        ]);

        $room = Room::where('number', '101')->first();
        app(LeaseService::class)->create([
            'user_id' => $tenant->id, 'room_id' => $room->id,
            'start_date' => now()->startOfMonth()->toDateString(),
            'end_date' => now()->addMonths(11)->endOfMonth()->toDateString(),
            'monthly_price' => $room->price,
        ]);

        app(InvoiceService::class)->generateForMonth(now()->month, now()->year);
    }
}
