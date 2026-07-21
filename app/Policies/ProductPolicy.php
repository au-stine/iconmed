<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Str;

class ProductPolicy
{
    /**
     * Helper to check if the user is an administrator safely.
     */
    protected function isAdmin(User $user): bool
    {
        // This converts your DB role to lowercase and trims spaces (e.g. " Admin " becomes "admin")
        $role = Str::lower(trim($user->role));
        
        return in_array($role, ['admin', 'administrator']);
    }

    public function create(User $user): bool
    {
        return $this->isAdmin($user);
    }

    public function update(User $user, Product $product): bool
    {
        return $this->isAdmin($user);
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->isAdmin($user);
    }
}