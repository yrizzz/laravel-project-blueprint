<?php

namespace App\Policies;

use App\Models\Equipment;
use App\Models\User;

/**
 * Maps the standard policy abilities to the seeded Spatie permissions,
 * so no role name is ever checked directly.
 */
class EquipmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('equipment.view');
    }

    public function create(User $user): bool
    {
        return $user->can('equipment.create');
    }

    public function update(User $user, Equipment $equipment): bool
    {
        return $user->can('equipment.update');
    }

    public function delete(User $user, Equipment $equipment): bool
    {
        return $user->can('equipment.delete');
    }
}
