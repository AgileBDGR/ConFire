<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user can register with a new organization name
     */
    public function test_user_can_register_with_new_organization()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'John Doe',
            'email' => 'john@newcompany.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'organization_name' => 'New Company Ltd',
            'role' => 'admin',
        ]);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'user' => ['id', 'name', 'email', 'organization'],
            'token',
        ]);

        // Verify user was created
        $this->assertDatabaseHas('users', [
            'email' => 'john@newcompany.com',
            'name' => 'John Doe',
        ]);

        // Verify organization was created
        $this->assertDatabaseHas('organizations', [
            'name' => 'New Company Ltd',
        ]);

        // Verify user is linked to the organization
        $user = User::where('email', 'john@newcompany.com')->first();
        $organization = Organization::where('name', 'New Company Ltd')->first();
        
        $this->assertEquals($organization->id, $user->organization_id);
    }

    /**
     * Test user can register with existing organization name
     */
    public function test_user_can_register_with_existing_organization()
    {
        // Create an existing organization
        $existingOrg = Organization::create([
            'name' => 'Existing Company',
            'description' => 'Already exists',
        ]);

        $response = $this->postJson('/api/register', [
            'name' => 'Jane Smith',
            'email' => 'jane@existingcompany.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'organization_name' => 'Existing Company', // Same name
            'role' => 'guest',
        ]);

        $response->assertStatus(201);

        // Verify user was created
        $this->assertDatabaseHas('users', [
            'email' => 'jane@existingcompany.com',
            'name' => 'Jane Smith',
        ]);

        // Verify no duplicate organization was created
        $this->assertEquals(1, Organization::where('name', 'Existing Company')->count());

        // Verify user is linked to the existing organization
        $user = User::where('email', 'jane@existingcompany.com')->first();
        $this->assertEquals($existingOrg->id, $user->organization_id);
    }
}
