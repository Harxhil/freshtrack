<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class AdminUserController extends Controller
{
    /**
     * Show all users
     */
    public function index()
    {
        $users = User::where('role', 'user')->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Block a user
     */
    public function block(User $user): RedirectResponse
    {
        $user->update([
            'is_blocked' => true
        ]);

        return back()->with('success', 'User blocked successfully.');
    }

    /**
     * Unblock a user
     */
    public function unblock(User $user): RedirectResponse
    {
        $user->update([
            'is_blocked' => false
        ]);

        return back()->with('success', 'User unblocked successfully.');
    }

    /**
     * Delete a user
     */
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }

    public function toggleBlock($id)
    {
        $user = User::findOrFail($id);

        // ❌ Prevent blocking admin
        if ($user->role === 'admin') {
            return back()->with('error', 'Admin cannot be blocked');
        }

        $user->is_blocked = !$user->is_blocked;
        $user->save();

        return back()->with('success', 'User status updated');
    }
}
