<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    protected static ?string $password;

    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password_hash' => static::$password ??= Hash::make('Password@123'),
            'phone' => '+8801' . fake()->randomElement(['7', '8', '9', '6', '5']) . fake()->numerify('########'),
            'role' => UserRole::STUDENT,
            'remember_token' => Str::random(10),
        ];
    }

    public function student(): static
    {
        return $this->state(fn () => ['role' => UserRole::STUDENT]);
    }

    public function worker(): static
    {
        return $this->state(fn () => ['role' => UserRole::WORKER]);
    }

    public function tourist(): static
    {
        return $this->state(fn () => ['role' => UserRole::TOURIST]);
    }

    public function agency(): static
    {
        return $this->state(fn () => ['role' => UserRole::AGENCY]);
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => UserRole::ADMIN]);
    }
}
