<?php

namespace App\Policies;

use App\Models\User;
use App\Models\module;
use Illuminate\Auth\Access\Response;

class ModulePolicy
{
    /**
     * Determine whether the user can view any models.
     * Cualquier usuario autenticado puede ver la lista de módulos
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * Cualquier usuario autenticado puede ver un módulo específico
     */
    public function view(User $user, module $module): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     * Solo administradores pueden crear módulos
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     * Solo administradores pueden actualizar módulos
     */
    public function update(User $user, module $module): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     * Solo administradores pueden eliminar módulos
     */
    public function delete(User $user, module $module): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     * Solo administradores pueden restaurar módulos eliminados
     */
    public function restore(User $user, module $module): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     * Solo administradores pueden eliminar permanentemente módulos
     */
    public function forceDelete(User $user, module $module): bool
    {
        return $user->isAdmin();
    }
}
