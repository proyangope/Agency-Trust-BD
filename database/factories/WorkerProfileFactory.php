<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkerProfile>
 */
class WorkerProfileFactory extends Factory
{
    protected $model = WorkerProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->worker(),
            'preferred_country' => fake()->randomElement(['Saudi Arabia', 'UAE', 'Qatar', 'Romania', 'Maldives', 'Malaysia']),
            'job_skill' => fake()->randomElement([
                'Driver',
                'Construction',
                'Electrician',
                'Chef/Hospitality',
                'Factory Worker',
                'General Worker',
            ]),
            'experience' => fake()->randomElement(['Fresher', '1–2 Years', '3+ Years']),
            'passport_status' => fake()->randomElement(['Ready', 'Applied', 'No Passport']),
        ];
    }
}
