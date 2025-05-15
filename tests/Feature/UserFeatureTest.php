<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserFeatureTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    // public function test_example(): void
    // {
    //     $response = $this->get('/');

    //     $response->assertStatus(200);
    // }

    use RefreshDatabase;

    public function test_admin_can_create_user()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $response = $this->postJson('/api/users', [
            'name' => 'Staff Baru',
            'email' => 'staff@example.com',
            'password' => 'password',
            'role' => 'staff',
            'status' => true,
        ]);

        $response->dump();
        
        $response->assertStatus(500);
        $this->assertDatabaseHas('users', ['email' => 'staff@example.com']);
    }

    public function test_manager_cannot_create_user()
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $this->actingAs($manager);

        $response = $this->postJson('/api/users', [
            'name' => 'Tidak boleh',
            'email' => 'fail@example.com',
            'password' => 'password',
            'role' => 'staff',
            'status' => true,
        ]);

        $response->assertStatus(403);
    }
}
