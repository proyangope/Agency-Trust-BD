<?php

namespace App\Policies;

use App\Enums\ReviewStatus;
use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function reply(User $user, Review $review): bool
    {
        return $user->isAgency()
            && $user->agency !== null
            && $review->agency_id === $user->agency->agency_id
            && $review->status === ReviewStatus::APPROVED
            && $review->agency_reply === null;
    }

    public function delete(User $user, Review $review): bool
    {
        // Business Rule 2: Agencies can NEVER delete, edit, or hide client reviews.
        return false;
    }

    public function moderate(User $user): bool
    {
        return $user->isAdmin();
    }
}
