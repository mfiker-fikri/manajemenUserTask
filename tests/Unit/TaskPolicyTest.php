<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Models\User;
use App\Policies\TaskPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
// use PHPUnit\Framework\TestCase;

class TaskPolicyTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    // public function test_example(): void
    // {
    //     $this->assertTrue(true);
    // }

    use RefreshDatabase;
    
    public function test_manager_only_assign_to_staff()
    {
        
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);
        $manager = User::factory()->create(['role' => 'manager']);

        $taskToStaff = new Task(['assigned_to' => $staff->id]);
        $taskToManager = new Task(['assigned_to' => $manager->id]);

        $policy = new TaskPolicy();

        $this->assertTrue($policy->assign($admin, $taskToStaff));
        $this->assertTrue($policy->assign($admin, $taskToManager));
    }
}
