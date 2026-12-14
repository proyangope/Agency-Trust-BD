<?php

namespace App\Policies;

use App\Models\ConsultationLead;
use App\Models\User;

class ConsultationLeadPolicy
{
    public function view(User $user, ConsultationLead $lead): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isClient()) {
            return $lead->client_user_id === $user->user_id;
        }

        if ($user->isAgency() && $user->agency) {
            return $lead->agency_id === $user->agency->agency_id;
        }

        return false;
    }

    public function updateStatus(User $user, ConsultationLead $lead): bool
    {
        return $user->isAgency()
            && $user->agency !== null
            && $lead->agency_id === $user->agency->agency_id;
    }
}
