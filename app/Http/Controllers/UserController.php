<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of users (Admin only)
     */
    public function index()
    {
        $users = User::paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for editing a user (Admin only)
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update a user role (Admin only)
     */
    public function update(Request $request, User $user)
    {
        // Prevent admin dari mengubah diri sendiri
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak bisa mengubah role diri sendiri.');
        }

        $validated = $request->validate([
            'role' => 'required|in:admin,user',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users')->with('success', 'Role user berhasil diubah!');
    }

    /**
     * Delete a user (Admin only)
     */
    public function destroy(User $user)
    {
        // Prevent admin dari menghapus diri sendiri
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun diri sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus!');
    }
}
