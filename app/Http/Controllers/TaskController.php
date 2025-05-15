<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Str;

class TaskController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return Task::all();
        } elseif ($user->role === 'manager') {
            return Task::where('created_by', $user->id)
                ->orWhere('assigned_to', $user->id)
                ->get();
        } else {
            return Task::where('assigned_to', $user->id)->get();
        }
    }

    public function store(Request $request)
    {
        

        $validated = Validator::make($request->all(),[
            'title' => 'required|string',
            'description' => 'required|string',
            'assigned_to' => 'required|uuid|exists:users,id',
            'status' => 'required|in:pending,in_progress,done',
            'due_date' => 'required|date',
        ]);

        if ($validated->fails()) {
            return response()->json($validated->errors(), 422);
        }

        $validated['id'] = 
        // (string) \Illuminate\Support\
        Str::uuid();
        $validated['created_by'] = auth()->user()->id;

        if (Gate::denies('assign', new Task($validated))) {
            return response()->json(['message' => 'Unauthorized to assign task'], 403);
        }

        $task = Task::create($validated);

        return response()->json($task, 201);
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        // Validasi hanya admin, manager (own), staff (own) bisa update
        if (auth()->user()->role === 'staff' && $task->assigned_to !== auth()->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'string',
            'description' => 'string',
            'status' => 'in:pending,in_progress,done',
            'due_date' => 'date',
        ]);

        $task->update($validated);

        return $task;
    }

    public function exportCsv()
    {
        $user = auth()->user();

        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $tasks = Task::all(); // Bisa filter berdasarkan role kalau perlu

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="tasks_export.csv"',
        ];

        $callback = function () use ($tasks) {
            $handle = fopen('php://output', 'w');
            // Header kolom CSV
            fputcsv($handle, ['ID', 'Title', 'Description', 'Status', 'Due Date', 'Assigned To']);

            foreach ($tasks as $task) {
                fputcsv($handle, [
                    $task->id,
                    $task->title,
                    $task->description,
                    $task->status,
                    $task->due_date,
                    $task->assigned_to,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        if (Gate::denies('delete', $task)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $task->delete();

        return response()->json(['message' => 'Task deleted']);
    }
}
