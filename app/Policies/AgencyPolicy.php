<?php

namespace App\Policies;

use App\Enums\AgencyStatus;
use App\Models\Agency;
use App\Models\User;

class AgencyPolicy
{
    public function viewPublic(?User $user, Agency $agency): bool
    {
        if ($agency->status === AgencyStatus::APPROVED) {
            return true;
        }

        if (! $user) {
            return false;
        }

        return $user->isAdmin() || $agency->user_id === $user->user_id;
    }

    public function manage(User $user, Agency $agency): bool
    {
        return $user->isAgency() && $agency->user_id === $user->user_id;
    }

    public function viewConfidentialDocuments(User $user): bool
    {
        return $user->isAdmin();
    }
}
