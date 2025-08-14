<?php

namespace App\Policies;

use App\Models\Financials;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class FinancialsPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole('admin', 'front desk');
        
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Financials $financials): bool
    {
        return $user->hasAnyRole('admin', 'front desk');

    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole('admin', 'front desk');

    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Financials $financials): bool
    {
        return $user->hasAnyRole('admin', 'front desk');

    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Financials $financials): bool
    {
        return $user->hasAnyRole('admin', 'front desk');

    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Financials $financials): bool
    {
        return $user->hasAnyRole('admin', 'front desk');

    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Financials $financials): bool
    {
        return $user->hasAnyRole('admin', 'front desk');

    }
}
