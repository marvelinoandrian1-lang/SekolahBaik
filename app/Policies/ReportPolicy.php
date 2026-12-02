<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    public function view(User $user, Report $report): bool
    {
        return Report::query()
            ->visibleTo($user)
            ->whereKey($report->getKey())
            ->exists();
    }

    public function create(User $user): bool
    {
        return $user->isSiswa() || $user->isGuru();
    }

    public function assign(User $user, Report $report): bool
    {
        return $user->isAdmin();
    }

    public function updateStatus(User $user, Report $report): bool
    {
        if (! $user->isPetugas() || $report->status->isFinal()) {
            return false;
        }

        return $report->assignments()
            ->where('assigned_to_user_id', $user->getKey())
            ->where('is_active', true)
            ->exists();
    }
}
