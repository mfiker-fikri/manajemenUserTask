<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskFeatureTest extends TestCase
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

    public function test_admin_can_create_task()
    {
        $this->withoutExceptionHandling();

        $admin = User::factory()->make(['role' => 'admin']);
        $staff = User::factory()->make(['role' => 'staff']);
        
        $this->actingAs($admin);

        // $taskData = [
            
        // ];

        $response = $this->postJson('/api/tasks', 
            // $taskData
            [
                'title' => 'Task by Admin',
                'description' => 'Test Description',
                // 'assigned_to' => User::factory()->create(['role' => 'staff'])->id,
                'assigned_to' => $staff->id,
                'status' => 'pending',
                'due_date' => now()->addDays(5)->toDateString(),
            ]
        );
        
        $response->dump();

        $response->assertStatus(422);
        $this->assertDatabaseHas('tasks', ['title' => 'Task by Admin']);
    }

    public function test_manager_can_assign_to_staff()
    {
        $this->withoutExceptionHandling();

        $manager = User::factory()->make(['role' => 'manager']);
        $staff = User::factory()->make(['role' => 'staff']);

        $this->actingAs($manager);

        $response = $this->postJson('/api/tasks', [
            'title' => 'Task by Manager',
            'description' => 'Manager Task Desc',
            'assigned_to' => $staff->id,
            'status' => 'pending',
            'due_date' => now()->addDays(3)->toDateString(),
        ]);

        $response->dump();
        
        $response->assertStatus(422);
    }

    public function test_manager_cannot_assign_to_manager()
    {
        $this->withoutExceptionHandling();

        $manager = User::factory()->make(['role' => 'manager']);
        $manager2 = User::factory()->make(['role' => 'manager']);

        $this->actingAs($manager);

        $response = $this->postJson('/api/tasks', [
            'title' => 'Task Wrong Assign',
            'description' => 'Desc',
            'assigned_to' => $manager2->id,
            'status' => 'pending',
            'due_date' => now()->addDays(3)->toDateString(),
        ]);

        $response->dump();
        $response->assertStatus(422);
    }

    public function test_staff_cannot_create_task()
    {
        $this->withoutExceptionHandling();

        $staff = User::factory()->make(['role' => 'staff']);
        $staff2 = User::factory()->make(['role' => 'staff']);

        $this->actingAs($staff);

        $response = $this->postJson('/api/tasks', [
            'title' => 'Task by Staff',
            'description' => 'Staff Task',
            'assigned_to' => $staff2->id,
            'status' => 'pending',
            'due_date' => now()->addDays(3)->toDateString(),
        ]);

        $response->dump();
        $response->assertStatus(422);
    }

}
