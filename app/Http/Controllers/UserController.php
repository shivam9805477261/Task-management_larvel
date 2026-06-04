<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('super_admin'), 403);

        $users = User::orderBy('id', 'asc')
            ->get();
        $roles = User::ROLES;
        $taskPermissions = User::TASK_PERMISSIONS;

        return view('admin.users', compact('users', 'roles', 'taskPermissions'));
    }

    public function updateRole(Request $request, User $user)
    {
        abort_unless($request->user()->hasRole('super_admin'), 403);

        $validated = $request->validate([
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'task_permission' => ['required', Rule::in(array_keys(User::TASK_PERMISSIONS))],
        ]);

        if ($request->user()->is($user) && $validated['role'] !== 'super_admin') {
            return back()->with('error', 'You cannot remove your own super admin role.');
        }

        $user->update([
            'role' => $validated['role'],
            'task_permission' => $validated['task_permission'],
        ]);

        return back()->with('success', 'User permissions updated successfully.');
    }

    public function destroy(Request $request, User $user)
    {
        abort_unless($request->user()->hasRole('super_admin'), 403);

        if ($request->user()->is($user)) {
            return back()->with('error', 'You cannot delete your own super admin account.');
        }

        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }
}
