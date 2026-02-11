<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Volunteer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VolunteerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->token = auth('api')->login($this->user);
    }

    public function test_authenticated_user_can_create_volunteer()
    {
        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->postJson('/api/volunteers', [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'country_code' => '+1',
                'mobile' => '1234567890',
                'status' => 'active',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data',
            ]);

        $this->assertDatabaseHas('volunteers', [
            'email' => 'john@example.com',
        ]);
    }

    public function test_authenticated_user_can_get_volunteers_list()
    {
        Volunteer::factory()->count(5)->create();

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson('/api/volunteers');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data',
                'pagination',
            ]);
    }

    public function test_authenticated_user_can_get_volunteer_statistics()
    {
        Volunteer::factory()->count(3)->create(['status' => 'active']);
        Volunteer::factory()->count(2)->create(['status' => 'inactive']);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson('/api/volunteers/statistics');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'total' => 5,
                    'active' => 3,
                    'inactive' => 2,
                ],
            ]);
    }

    public function test_authenticated_user_can_update_volunteer()
    {
        $volunteer = Volunteer::factory()->create();

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson("/api/volunteers/{$volunteer->id}", [
                'name' => 'Updated Name',
                'email' => $volunteer->email,
                'country_code' => $volunteer->country_code,
                'mobile' => $volunteer->mobile,
                'status' => 'inactive',
            ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('volunteers', [
            'id' => $volunteer->id,
            'name' => 'Updated Name',
            'status' => 'inactive',
        ]);
    }

    public function test_authenticated_user_can_delete_volunteer()
    {
        $volunteer = Volunteer::factory()->create();

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->deleteJson("/api/volunteers/{$volunteer->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('volunteers', [
            'id' => $volunteer->id,
        ]);
    }
}
