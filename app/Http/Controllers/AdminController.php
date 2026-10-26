<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function index(): View
    {
        $users = User::with('roles')->orderBy('name')->paginate(15);
        $roles = Role::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role_id' => ['required', Rule::exists(config('permission.table_names.roles'), 'id')],
        ]);
        $role = Role::query()->findOrFail($validated['role_id']);

        if ($request->user()->is($user) && ! User::isAdminRoleName($role->name)) {
            return back()->with('error', 'Anda tidak dapat menurunkan role akun Anda sendiri.');
        }

        $user->syncRoles([$role]);

        return back()->with('status', "Role {$user->name} diubah menjadi {$role->name}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->isAdmin() && User::role(User::ROLE_ADMIN)->count() <= 1) {
            return back()->with('error', 'Akun admin terakhir tidak dapat dihapus.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('status', "Akun {$name} berhasil dihapus.");
    }
}
