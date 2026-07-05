<?php

namespace App\Observers;

use App\Models\User;
use Spatie\Permission\Models\Role;

class UserObserver
{
    public function created(User $user): void
    {
        if ($user->getRoleNames()->isEmpty() && Role::where('name', 'user')->exists()) {
            $user->assignRole('user');
        }
    }
}
