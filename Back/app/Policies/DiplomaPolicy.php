<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Diploma;
use Illuminate\Auth\Access\Response;

class DiplomaPolicy
{
    /**
     * Determine whether the user can view any models.
     * Cualquier usuario autenticado puede ver la lista de diplomas
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * Cualquier usuario autenticado puede ver un diploma específico
     */
    public function view(User $user, Diploma $diploma): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     * Solo administradores pueden crear diplomas
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     * Solo administradores pueden actualizar diplomas
     */
    public function update(User $user, Diploma $diploma): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     * Solo administradores pueden eliminar diplomas
     */
    public function delete(User $user, Diploma $diploma): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     * Solo administradores pueden restaurar diplomas eliminados
     */
    public function restore(User $user, Diploma $diploma): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     * Solo administradores pueden eliminar permanentemente diplomas
     */
    public function forceDelete(User $user, Diploma $diploma): bool
    {
        return $user->isAdmin();
    }
}
