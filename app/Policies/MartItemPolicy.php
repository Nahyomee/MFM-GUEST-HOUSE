<?php

namespace App\Policies;

use App\Models\MartItem;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MartItemPolicy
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
    public function view(User $user, MartItem $martItem): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user != null && $user->hasAnyRole('admin', 'front desk');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, MartItem $martItem): bool
    {
        return $user != null && $user->hasAnyRole('admin', 'front desk');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MartItem $martItem): bool
    {
        return $user != null && $user->hasAnyRole('admin', 'front desk');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, MartItem $martItem): bool
    {
        return $user != null && $user->hasAnyRole('admin', 'front desk');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, MartItem $martItem): bool
    {
        return $user != null && $user->hasAnyRole('admin', 'front desk');
    }
}
