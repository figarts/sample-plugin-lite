<?php

namespace Figarts\Skeleton\Http\Controllers;

use Figarts\Skeleton\Http\Request;
use Figarts\Skeleton\Models\User;

/**
 * User Controller
 * 
 * Example controller demonstrating Laravel-like functionality
 */
class UserController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index(Request $request)
    {
        $users = User::all();
        
        return $this->json([
            'users' => $users,
            'count' => count($users)
        ]);
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => wp_hash_password($request->input('password')),
        ]);

        return $this->json([
            'message' => 'User created successfully',
            'user' => $user
        ], 201);
    }

    /**
     * Display the specified user
     */
    public function show(Request $request)
    {
        $id = $request->input('id');
        $user = User::find($id);

        if (!$user) {
            return $this->json(['error' => 'User not found'], 404);
        }

        return $this->json(['user' => $user]);
    }

    /**
     * Update the specified user
     */
    public function update(Request $request)
    {
        $id = $request->input('id');
        $user = User::find($id);

        if (!$user) {
            return $this->json(['error' => 'User not found'], 404);
        }

        $user->fill($request->all());
        $user->save();

        return $this->json([
            'message' => 'User updated successfully',
            'user' => $user
        ]);
    }

    /**
     * Remove the specified user
     */
    public function destroy(Request $request)
    {
        $id = $request->input('id');
        $user = User::find($id);

        if (!$user) {
            return $this->json(['error' => 'User not found'], 404);
        }

        $user->delete();

        return $this->json(['message' => 'User deleted successfully']);
    }
}
