<?php

namespace App\Policies;

use App\Models\User;
use App\Models\author;
use Illuminate\Auth\Access\Response;

class AuthorPolicy
{
    /**
     * Determine whether the user can view any models.
     * Cualquier usuario autenticado puede ver la lista de autores
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * Cualquier usuario autenticado puede ver un autor específico
     */
    public function view(User $user, author $author): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     * Solo administradores pueden crear autores
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     * Solo administradores pueden actualizar autores
     */
    public function update(User $user, author $author): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     * Solo administradores pueden eliminar autores
     */
    public function delete(User $user, author $author): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     * Solo administradores pueden restaurar autores eliminados
     */
    public function restore(User $user, author $author): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     * Solo administradores pueden eliminar permanentemente autores
     */
    public function forceDelete(User $user, author $author): bool
    {
        return $user->isAdmin();
    }
}
