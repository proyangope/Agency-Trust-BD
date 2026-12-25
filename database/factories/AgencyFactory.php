<?php

namespace Database\Factories;

use App\Enums\AgencyStatus;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agency>
 */
class AgencyFactory extends Factory
{
    protected $model = Agency::class;

    public function definition(): array
    {
        $city = fake()->randomElement(['Dhaka', 'Chattogram', 'Sylhet', 'Cumilla']);
        $phone = '+88017' . fake()->numerify('########');

        return [
            'user_id' => User::factory()->agency(),
            'agency_name' => fake()->company() . ' Overseas Consultants',
            'logo_path' => null,
            'city' => $city,
            'office_address' => fake()->streetAddress() . ", {$city}, Bangladesh",
            'google_maps_url' => 'https://maps.google.com/?q=' . urlencode("{$city}, Bangladesh"),
            'whatsapp_no' => $phone,
            'phone_no' => $phone,
            'description' => fake()->paragraph(2),
            'services' => fake()->randomElements(['Study Abroad', 'Work Permit', 'Tourist Visa'], fake()->numberBetween(1, 3)),
            'target_countries' => fake()->randomElements(
                ['UK', 'Canada', 'USA', 'Australia', 'Saudi Arabia', 'UAE', 'Qatar', 'Romania'],
                fake()->numberBetween(2, 4)
            ),
            'trade_license_doc' => 'private/agency-docs/sample-trade-license.pdf',
            'owner_nid_doc' => 'private/agency-docs/sample-owner-nid.pdf',
            'office_photo_doc' => 'private/agency-docs/sample-office-photo.jpg',
            'bmet_rl_no' => 'RL-' . fake()->numberBetween(1000, 2999),
            'bmet_rl_doc' => 'private/agency-docs/sample-bmet-rl.pdf',
            'mocat_atab_no' => null,
            'mocat_atab_doc' => null,
            'status' => AgencyStatus::PENDING,
            'rejection_reason' => null,
            'base_docs_verified' => false,
            'regulatory_verified' => false,
            'penalty_deduction' => 0,
            'trust_score' => 0,
            'verified_at' => null,
            'verified_by' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => AgencyStatus::APPROVED,
            'base_docs_verified' => true,
            'regulatory_verified' => true,
            'trust_score' => 70,
            'verified_at' => now()->subDays(fake()->numberBetween(5, 60)),
        ]);
    }
}
