<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function view(User $user, User $target): bool
    {
        return $user->isStaff() || $user->id === $target->id;
    }

    public function update(User $user, User $target): bool
    {
        return $user->isAdmin() || ($user->isPengelola() && $target->isPenghuni()) || $user->id === $target->id;
    }
}
