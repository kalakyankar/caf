<?php

namespace App\Policies;

use App\Models\Cafe;
use App\Models\User;

class CafePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Cafe $cafe): bool
    {
        if ($cafe->isApproved()) {
            return true;
        }

        return $user && $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Cafe $cafe): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Cafe $cafe): bool
    {
        return $user->isAdmin();
    }

    public function moderate(User $user): bool
    {
        return $user->isAdmin();
    }
}