<?php

namespace App\Policies;

use App\Models\Petition;
use App\Models\User;

class PetitionPolicy
{
    // Se ejecuta antes que cualquier otro método:
    // el administrador puede hacerlo todo
    public function before(User $user, string $ability): ?bool
    {
        if ($user->role_id == 2) {
            return true;
        }

        return null; // null = seguir con el método concreto (update, delete...)
    }

    // Cualquiera puede ver una petición
    public function view(?User $user, Petition $petition): bool
    {
        return true;
    }

    // Cualquier usuario con sesión puede crear peticiones
    public function create(User $user): bool
    {
        return true;
    }

    // Solo el creador puede editarla
    public function update(User $user, Petition $petition): bool
    {
        return $user->id == $petition->user_id;
    }

    // Solo el creador puede borrarla
    public function delete(User $user, Petition $petition): bool
    {
        return $user->id == $petition->user_id;
    }
}
