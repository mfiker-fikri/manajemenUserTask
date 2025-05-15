<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return User::all();
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Only admin can create user'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,manager,staff',
            'status' => 'required|boolean',
        ]);

        $validated['id'] = (string) \Illuminate\Support\Str::uuid();
        $validated['password'] = bcrypt($validated['password']);
        // Hash::make($validated['password']);

        $user = User::create($validated);

        return response()->json($user, 201);
    }
}
