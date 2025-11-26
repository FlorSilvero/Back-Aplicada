<?php

namespace App\Policies;

use App\Models\Topic;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TopicPolicy
{
    /**
     * Determine whether the user can view any models.
     * Cualquier usuario autenticado puede ver la lista de tópicos
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * Cualquier usuario autenticado puede ver un tópico específico
     */
    public function view(User $user, Topic $topic): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     * Solo administradores pueden crear tópicos
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     * Solo administradores pueden actualizar tópicos
     */
    public function update(User $user, Topic $topic): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     * Solo administradores pueden eliminar tópicos
     */
    public function delete(User $user, Topic $topic): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     * Solo administradores pueden restaurar tópicos eliminados
     */
    public function restore(User $user, Topic $topic): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     * Solo administradores pueden eliminar permanentemente tópicos
     */
    public function forceDelete(User $user, Topic $topic): bool
    {
        return $user->isAdmin();
    }
}
