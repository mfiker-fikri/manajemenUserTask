<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    // 
    public function assign(User $user, Task $task)
    {
        if ($user->role === 'admin') return true;
        
        if ($user->role === 'manager') {
            // return User::find($task->assigned_to)->role === 'staff';
            $assignee = User::find($task->assigned_to);
            if ($assignee && $assignee->role === 'staff') {
                return true;
            }
        }

        return false;
        // return $user->role === 'admin';
    }

    /**
     * Determine whether the user can view any models.
     */
    // public function viewAny(User $user): bool
    // {
    //     //
    // }

    /**
     * Determine whether the user can view the model.
     */
    // public function view(User $user, Task $task): bool
    // {
    //     //
    // }

    /**
     * Determine whether the user can create models.
     */
    // public function create(User $user): bool
    // {
    //     //
    // }

    /**
     * Determine whether the user can update the model.
     */
    // public function update(User $user, Task $task): bool
    // {
    //     //
    // }

    /**
     * Determine whether the user can delete the model.
     */
    // public function delete(User $user, Task $task): bool
    // {
    //     //
    // }
    // public function delete(User $user, Task $task)
    // {
    //     return $user->role === 'admin' || $user->id === $task->created_by;
    // }

    /**
     * Determine whether the user can restore the model.
     */
    // public function restore(User $user, Task $task): bool
    // {
    //     //
    // }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Task $task): bool
    {
        //
    }

    



}
