<?php

namespace App\Livewire;

/** Livewire mengirim request update terpisah, jadi hak akses dicek ulang di sini. */
trait StaffOnly
{
    public function boot(): void
    {
        abort_unless(auth()->check() && auth()->user()->isStaff() && auth()->user()->is_active, 403);
    }
}
