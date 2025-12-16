<?php

namespace App\Policies;

use App\Models\Partition;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PartitionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Partition $partition): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isArrangeur() || $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Partition $partition): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isArrangeur()) {
            return $user->user_id === $partition->user_id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Partition $partition): bool
    {
        if ($user->role === 'admin' || $user->isAdmin()) {
            return true;
        }
        if ($user->role === 'arrangeur' || $user->isArrangeur()) {
            return $user->user_id === $partition->user_id;
        }

        return false;
    }
}
