<?php

namespace App\Policies;

use App\Enums\UserPositions;
use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        return $user->position === UserPositions::Admin && $user->id !== $model->id;
    }
}
