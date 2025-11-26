<?php

namespace App\Policies;

use App\Models\AcademicArea;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AcademicAreaPolicy
{
    /**
     * Determine whether the user can view any models.
     * Cualquier usuario autenticado puede ver la lista de áreas académicas
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * Cualquier usuario autenticado puede ver un área académica específica
     */
    public function view(User $user, AcademicArea $academicArea): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     * Solo administradores pueden crear áreas académicas
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     * Solo administradores pueden actualizar áreas académicas
     */
    public function update(User $user, AcademicArea $academicArea): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     * Solo administradores pueden eliminar áreas académicas
     */
    public function delete(User $user, AcademicArea $academicArea): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     * Solo administradores pueden restaurar áreas académicas eliminadas
     */
    public function restore(User $user, AcademicArea $academicArea): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     * Solo administradores pueden eliminar permanentemente áreas académicas
     */
    public function forceDelete(User $user, AcademicArea $academicArea): bool
    {
        return $user->isAdmin();
    }
}
