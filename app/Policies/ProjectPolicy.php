<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProjectPolicy
{
    use HandlesAuthorization;

    /** Admin bisa semua */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) return true;
        return null;
    }

    /** Semua role bisa lihat list */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /** Semua role bisa lihat detail */
    public function view(User $user, Project $project): bool
    {
        return true;
    }

    /** Hanya admin & manager yang bisa membuat proyek */
    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'manager']);
    }

    /** Admin & manager bisa edit, staff tidak */
    public function update(User $user, Project $project): bool
    {
        return $user->hasRole(['admin', 'manager']);
    }

    /** Hanya admin yang bisa hapus */
    public function delete(User $user, Project $project): bool
    {
        return $user->isAdmin();
    }

    /** Restore soft-deleted - admin only */
    public function restore(User $user, Project $project): bool
    {
        return $user->isAdmin();
    }

    /** Ubah status proyek */
    public function updateStatus(User $user, Project $project): bool
    {
        return $user->hasRole(['admin', 'manager']);
    }

    /** Update progress fisik */
    public function updateProgress(User $user, Project $project): bool
    {
        return $user->hasRole(['admin', 'manager', 'staff']);
    }
}
