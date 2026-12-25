<?php

namespace Database\Factories;

use App\Enums\ReviewStatus;
use App\Models\Agency;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        return [
            'client_user_id' => User::factory()->student(),
            'agency_id' => Agency::factory()->approved(),
            'country' => fake()->randomElement(Review::COUNTRIES),
            'rating' => fake()->numberBetween(4, 5),
            'review_text' => fake()->paragraph(2),
            'proof_doc' => 'private/review-proofs/sample-receipt.pdf',
            'status' => ReviewStatus::PENDING,
            'admin_note' => null,
            'agency_reply' => null,
            'replied_at' => null,
            'moderated_at' => null,
            'moderated_by' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => ReviewStatus::APPROVED,
            'moderated_at' => now()->subDays(fake()->numberBetween(1, 20)),
        ]);
    }
}
