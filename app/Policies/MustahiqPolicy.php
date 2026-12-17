<?php

namespace App\Policies;

use App\Models\Mustahiq;
use App\Models\User;

class MustahiqPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdminPusat() || ($user->isAdminCabang() && $user->asrama_id !== null);
    }

    public function view(User $user, Mustahiq $mustahiq): bool
    {
        if ($user->isAdminPusat()) {
            return true;
        }

        if ($user->isAdminCabang()) {
            return $user->asrama_id !== null && (int) $user->asrama_id === (int) $mustahiq->asrama_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdminPusat() || ($user->isAdminCabang() && $user->asrama_id !== null);
    }

    public function update(User $user, Mustahiq $mustahiq): bool
    {
        if ($user->isAdminPusat()) {
            return true;
        }

        if ($user->isAdminCabang()) {
            return $user->asrama_id !== null && (int) $user->asrama_id === (int) $mustahiq->asrama_id;
        }

        return false;
    }

    public function export(User $user): bool
    {
        return $user->isAdminPusat() || ($user->isAdminCabang() && $user->asrama_id !== null);
    }
}
