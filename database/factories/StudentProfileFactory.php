<?php

namespace Database\Factories;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentProfile>
 */
class StudentProfileFactory extends Factory
{
    protected $model = StudentProfile::class;

    public function definition(): array
    {
        $testType = fake()->randomElement(['IELTS', 'PTE', 'TOEFL']);

        return [
            'user_id' => User::factory()->student(),
            'target_country' => fake()->randomElement(['UK', 'Canada', 'USA', 'Australia', 'Germany', 'Malaysia']),
            'expected_intake' => fake()->randomElement(['Fall 2026', 'Spring 2027', 'Summer 2027']),
            'budget' => fake()->randomElement([1500000, 2200000, 3000000, 4500000]),
            'intended_major' => fake()->randomElement(['Computer Science (CSE)', 'BBA', 'Nursing', 'Data Science', 'Civil Engineering']),
            'funding_interest' => fake()->randomElement(['Self-Funded', 'Looking for Scholarship']),
            'latest_degree' => fake()->randomElement(['HSC', "Bachelor's", "Master's"]),
            'institution_name' => fake()->randomElement([
                'Notre Dame College, Dhaka',
                'North South University',
                'BRAC University',
                'Dhaka University',
                'Chittagong College',
            ]),
            'ssc_gpa' => fake()->randomFloat(2, 4.20, 5.00),
            'hsc_gpa' => fake()->randomFloat(2, 4.00, 5.00),
            'cgpa' => fake()->randomFloat(2, 3.10, 3.95),
            'graduation_year' => fake()->numberBetween(2020, 2026),
            'english_test_type' => $testType,
            'ielts_score' => $testType === 'IELTS' ? fake()->randomElement([6.0, 6.5, 7.0, 7.5]) : fake()->numberBetween(58, 95),
            'moi_status' => fake()->randomElement(['Have MOI', 'Planning to Take', 'Not Applicable']),
            'study_gap' => fake()->randomElement(['No Gap', '1 Year', '2 Years', '3+ Years']),
            'current_occupation' => fake()->randomElement(['Student', 'Employed', 'Unemployed']),
            'passport_status' => fake()->randomElement(['Have Passport', 'Applied', 'No Passport']),
            'current_city' => fake()->randomElement(['Dhaka', 'Chattogram', 'Sylhet', 'Rajshahi', 'Khulna']),
            'additional_notes' => fake()->sentence(),
        ];
    }
}
