<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function view(User $user, Payment $payment): bool
    {
        return $user->isStaff() || $payment->user_id === $user->id;
    }

    public function verify(User $user, Payment $payment): bool
    {
        return $user->isStaff() && $payment->status === 'menunggu';
    }
}
