<?php

namespace App\Policies;

use App\Models\Approval;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ApprovalPolicy
{
    use HandlesAuthorization;

    /** Admin bypass semua */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) return true;
        return null;
    }

    /**
     * viewAny: admin & manager lihat semua, staff lihat miliknya sendiri.
     * Staff BOLEH masuk halaman /approvals (tidak 403).
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'manager', 'staff']);
    }

    /**
     * view: admin & manager bisa lihat semua.
     * Staff hanya bisa lihat approval yang dia ajukan sendiri.
     */
    public function view(User $user, Approval $approval): bool
    {
        if ($user->hasRole(['admin', 'manager'])) return true;
        return $approval->requested_by === $user->id;
    }

    /** Semua role bisa mengajukan approval */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * review (approve/reject): hanya admin & manager.
     * Tidak bisa review milik sendiri.
     */
    public function review(User $user, Approval $approval): bool
    {
        if (!$user->hasRole(['admin', 'manager'])) return false;
        return $approval->requested_by !== $user->id;
    }
}