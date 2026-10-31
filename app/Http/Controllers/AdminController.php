<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $users = User::with('role')->orderBy('name')->paginate(15);
        $roles = Role::query()->orderBy('id')->get(['id', 'name', 'label']);

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role_id' => ['required', Rule::exists('roles', 'id')],
        ]);
        $role = Role::query()->findOrFail($validated['role_id']);

        if ($request->user()->is($user) && ! User::isAdminRoleId($role->id)) {
            return back()->with('error', 'Anda tidak dapat menurunkan role akun Anda sendiri.');
        }

        $user->role()->associate($role);
        $user->save();

        return back()->with('status', "Role {$user->name} diubah menjadi {$role->label}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->isAdmin() && User::where('role_id', User::adminRoleId())->count() <= 1) {
            return back()->with('error', 'Akun admin terakhir tidak dapat dihapus.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('status', "Akun {$name} berhasil dihapus.");
    }
}