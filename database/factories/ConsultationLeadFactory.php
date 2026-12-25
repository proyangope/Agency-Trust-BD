<?php

namespace Database\Factories;

use App\Enums\LeadStatus;
use App\Enums\UserRole;
use App\Models\Agency;
use App\Models\ConsultationLead;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ConsultationLead>
 */
class ConsultationLeadFactory extends Factory
{
    protected $model = ConsultationLead::class;

    public function definition(): array
    {
        $status = fake()->randomElement([LeadStatus::NEW, LeadStatus::VIEWED, LeadStatus::CONTACTED]);

        return [
            'client_user_id' => User::factory()->student(),
            'agency_id' => Agency::factory()->approved(),
            'client_type' => UserRole::STUDENT,
            'status' => $status,
            'profile_snapshot' => [
                'type' => 'STUDENT',
                'target_country' => 'UK',
                'expected_intake' => 'Fall 2026',
            ],
            'viewed_at' => in_array($status, [LeadStatus::VIEWED, LeadStatus::CONTACTED], true) ? now()->subDays(2) : null,
            'contacted_at' => $status === LeadStatus::CONTACTED ? now()->subDay() : null,
        ];
    }
}
