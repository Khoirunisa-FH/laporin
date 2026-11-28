<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;

class ComplaintPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'pelapor';
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['petugas_sarpras', 'kabag_sarpras']);
    }

    public function view(User $user, Complaint $complaint): bool
    {
        return $user->id === $complaint->user_id
            || in_array($user->role, ['petugas_sarpras', 'kabag_sarpras']);
    }

    public function updateStatus(User $user, Complaint $complaint): bool
    {
        return $user->role === 'petugas_sarpras';
    }
}