<?php

namespace Database\Factories;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ActivityLog>
 */
class ActivityLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = ActivityLog::class;

    public function definition(): array
    {
        return [
           'id' => (string) Str::uuid(),
            'user_id' => $user->id,
            'action' => 'task_created',
            'description' => $this->faker->sentence,
            'logged_at' => now(),
        ];
    }
}
