<?php

namespace App\Policies;

use App\Models\Pembayaran;
use App\Models\User;

class PembayaranPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Pembayaran $pembayaran): bool
    {
        if ($user->role === 'admin') {
            return true;
        }
        
        return $user->penghuni && $user->penghuni->id === $pembayaran->penghuni_id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Pembayaran $pembayaran): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Pembayaran $pembayaran): bool
    {
        return $user->role === 'admin';
    }
}
