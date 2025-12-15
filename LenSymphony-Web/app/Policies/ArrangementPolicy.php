<?php

namespace App\Policies;

use App\Models\Arrangement;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ArrangementPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can play the arrangement.
     * Rule: Visitor -> NO. Logged in -> YES.
     */
    public function play(User $user, Arrangement $arrangement): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     * Rule: Arranger or Admin only.
     */
    public function create(User $user): bool
    {
        return $user->isArrangeur() || $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Arrangement $arrangement): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isArrangeur()) {
            return $user->id === $arrangement->user_id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Arrangement $arrangement): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isArrangeur()) {
            return $user->id === $arrangement->user_id;
        }

        return false;
    }
}
