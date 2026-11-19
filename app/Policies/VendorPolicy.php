<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vendor;

class VendorPolicy
{
    /** Admin and Staff may view the vendor directory. */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'staff'], true);
    }

    /** Admin and Staff may view an individual vendor. */
    public function view(User $user, Vendor $vendor): bool
    {
        return in_array($user->role, ['admin', 'staff'], true);
    }

    /** Admin and Staff may create vendors. */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'staff'], true);
    }

    /** Admin and Staff may update vendors. */
    public function update(User $user, Vendor $vendor): bool
    {
        return in_array($user->role, ['admin', 'staff'], true);
    }

    /** Only Admin may delete vendors. */
    public function delete(User $user, Vendor $vendor): bool
    {
        return $user->role === 'admin';
    }
}
