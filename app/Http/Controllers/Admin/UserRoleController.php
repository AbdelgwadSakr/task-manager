<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $roles = Role::query()->orderBy('name')->pluck('name');

        return view('admin.users.index', compact('users', 'roles', 'search'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $availableRoles = Role::query()->pluck('name')->all();

        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in($availableRoles)],
        ]);

        if (Auth::id() === $user->id && $validated['role'] !== 'admin') {
            return back()->with('error', 'You cannot remove your own admin role.');
        }

        $user->syncRoles([$validated['role']]);

        return back()->with('success', 'User role updated successfully.');
    }
}