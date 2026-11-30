<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function view(User $user, Invoice $invoice): bool
    {
        return $user->isStaff() || $invoice->lease->user_id === $user->id;
    }

    public function pay(User $user, Invoice $invoice): bool
    {
        return $user->isPenghuni()
            && $invoice->lease->user_id === $user->id
            && $invoice->isPayable();
    }

    public function manage(User $user, Invoice $invoice): bool
    {
        return $user->isStaff();
    }
}
