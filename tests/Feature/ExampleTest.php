<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_the_agency_details_page_returns_a_successful_response(): void
    {
        $owner = User::create([
            'name' => 'Agency Owner',
            'email' => 'owner@example.com',
            'phone' => '01700000000',
            'role' => 'AGENCY',
            'password' => Hash::make('Password123'),
        ]);

        $agency = Agency::create([
            'user_id' => $owner->id,
            'agency_name' => 'Test Agency',
            'slug' => 'test-agency',
            'office_address' => 'Dhaka',
            'status' => 'APPROVED',
            'trust_score' => 80,
            'average_rating' => 4.5,
            'services' => ['Study Abroad'],
            'target_countries' => ['UK'],
        ]);

        $this->get('/agency/'.$agency->slug)->assertOk();
    }

    public function test_admin_verifications_page_returns_a_successful_response(): void
    {
        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'verifications-admin@example.com',
            'phone' => '01700000001',
            'role' => 'ADMIN',
            'password' => Hash::make('Password123'),
        ]);

        $this->actingAs($admin)
            ->get('/admin/verifications')
            ->assertOk()
            ->assertSee('Agency verification queue');
    }

    public function test_admin_reviews_page_returns_a_successful_response(): void
    {
        $admin = User::create([
            'name' => 'Review Admin',
            'email' => 'reviews-admin@example.com',
            'phone' => '01700000002',
            'role' => 'ADMIN',
            'password' => Hash::make('Password123'),
        ]);

        $this->actingAs($admin)
            ->get('/admin/reviews')
            ->assertOk()
            ->assertSee('Review moderation queue');
    }
}
