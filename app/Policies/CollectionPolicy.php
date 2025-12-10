<?php

namespace App\Policies;

use App\Models\Collection;
use App\Models\User;

class CollectionPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Collection $collection): bool
    {
        if ($collection->is_published) {
            return true;
        }

        return $user && $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Collection $collection): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Collection $collection): bool
    {
        return $user->isAdmin();
    }
}