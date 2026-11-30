<?php

namespace App\Services;

use App\Models\Lease;
use App\Models\Room;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LeaseService
{
    /** Buat masa sewa baru dengan pengecekan tumpang tindih di dalam transaksi database. */
    public function create(array $data): Lease
    {
        return DB::transaction(function () use ($data) {
            $room = Room::lockForUpdate()->findOrFail($data['room_id']);

            $this->assertNoOverlap($room->id, (int) $data['user_id'], $data['start_date'], $data['end_date']);

            $lease = Lease::create([
                'user_id' => $data['user_id'],
                'room_id' => $room->id,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'monthly_price' => $data['monthly_price'],
                'status' => 'aktif',
            ]);

            $this->syncRoom($room);

            return $lease;
        });
    }

    public function update(Lease $lease, array $data): Lease
    {
        return DB::transaction(function () use ($lease, $data) {
            $oldRoomId = $lease->room_id;

            $ids = array_unique([$oldRoomId, (int) $data['room_id']]);
            sort($ids);
            Room::whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get();

            if ($data['status'] === 'aktif') {
                $this->assertNoOverlap((int) $data['room_id'], $lease->user_id, $data['start_date'], $data['end_date'], $lease->id);
            }

            $lease->update([
                'room_id' => $data['room_id'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'monthly_price' => $data['monthly_price'],
                'status' => $data['status'],
            ]);

            foreach ($ids as $id) {
                $this->syncRoom(Room::find($id));
            }

            return $lease;
        });
    }

    public function assertNoOverlap(int $roomId, int $userId, $start, $end, ?int $ignoreId = null): void
    {
        $overlap = fn ($q) => $q->where('status', 'aktif')
            ->whereDate('start_date', '<=', $end)
            ->whereDate('end_date', '>=', $start)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId));

        if ($overlap(Lease::where('room_id', $roomId))->exists()) {
            throw ValidationException::withMessages([
                'room_id' => 'Kamar ini sudah memiliki masa sewa aktif yang bertabrakan dengan rentang tanggal tersebut.',
            ]);
        }

        if ($overlap(Lease::where('user_id', $userId))->exists()) {
            throw ValidationException::withMessages([
                'start_date' => 'Penghuni ini sudah memiliki masa sewa aktif pada rentang tanggal tersebut.',
            ]);
        }
    }

    /** Status kamar otomatis: Terisi bila ada masa sewa aktif, selain itu Kosong. */
    public function syncRoom(?Room $room): void
    {
        if (! $room) {
            return;
        }

        $room->update([
            'status' => Lease::where('room_id', $room->id)->aktif()->exists() ? 'terisi' : 'kosong',
        ]);
    }

    /** Selesaikan masa sewa yang sudah melewati tanggal berakhir. */
    public function expireOverdue(): int
    {
        $count = 0;

        Lease::aktif()->whereDate('end_date', '<', now()->toDateString())->get()
            ->each(function (Lease $lease) use (&$count) {
                DB::transaction(function () use ($lease, &$count) {
                    $lease->update(['status' => 'selesai']);
                    $this->syncRoom($lease->room);
                    $count++;
                });
            });

        return $count;
    }
}
