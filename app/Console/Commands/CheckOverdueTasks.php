<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use App\Models\ActivityLog;
use Carbon\Carbon;

class CheckOverdueTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-overdue-tasks';
    protected $description = 'Check overdue tasks and log them';

    /**
     * The console command description.
     *
     * @var string
     */
    // protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tasks = Task::where('status', '!=', 'done')
            ->where('due_date', '<', Carbon::now())
            ->get();

        foreach ($tasks as $task) {
            ActivityLog::create([
                'user_id' => $task->assigned_to,
                'action' => 'task_overdue',
                'description' => "Task overdue: {$task->id}",
                'logged_at' => now(),
            ]);
        }

        $this->info('Overdue tasks checked and logged.');


    }
}
