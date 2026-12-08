<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Access;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

/**
 * Decides WHO has WHICH role. This is the link between users and the role/permission system.
 * (Users are created by registering, so there is no create/delete here.)
 */
class UserRoleController extends Controller
{
    public function index(): View
    {
        $users = User::with('roles')->orderBy('name')->paginate(10);

        return view('users.index', compact('users'));
    }

    /** GET /users/create -> form: new user + role(s). */
    public function create(Request $request): View
    {
        return view('users.create', [
            'roles'    => $this->assignableRoles($request),
            'selected' => [Access::DEFAULT_ROLE],
        ]);
    }

    /** POST /users -> create the user and give the chosen role(s). */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Password::defaults()],
            'roles'    => ['required', 'array', 'min:1'],
            'roles.*'  => ['string', Rule::exists('roles', 'name')->where('guard_name', 'web')],
        ]);

        // Only a Super Admin may hand out the Super Admin role.
        if (in_array(Access::SUPER_ADMIN, $data['roles'], true) && ! $request->user()->isSuperAdmin()) {
            abort(403);
        }

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
        ]);
        $user->syncRoles($data['roles']);

        return redirect()->route('users.index')->with('success', "User {$user->name} created.");
    }

    /** Roles the current user is allowed to hand out. */
    private function assignableRoles(Request $request)
    {
        $roles = Role::with('permissions')->orderBy('name')->get();

        if (! $request->user()->isSuperAdmin()) {
            $roles = $roles->reject(fn (Role $r) => $r->name === Access::SUPER_ADMIN)->values();
        }

        return $roles;
    }

    public function edit(Request $request, User $user): View|RedirectResponse
    {
        if ($blocked = $this->blocked($request, $user)) {
            return $blocked;
        }

        return view('users.edit', [
            'user'     => $user,
            'roles'    => $this->assignableRoles($request),
            'selected' => $user->roles->pluck('name')->all(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if ($blocked = $this->blocked($request, $user)) {
            return $blocked;
        }

        $data = $request->validate([
            'roles'   => ['nullable', 'array'],
            'roles.*' => ['string', Rule::exists('roles', 'name')->where('guard_name', 'web')],
        ]);

        $roles = $data['roles'] ?? [];

        // Privilege-escalation guard: nobody but a Super Admin can give the Super Admin role.
        if (in_array(Access::SUPER_ADMIN, $roles, true) && ! $request->user()->isSuperAdmin()) {
            abort(403);
        }

        $user->syncRoles($roles);

        return redirect()->route('users.index')->with('success', "Roles updated for {$user->name}.");
    }

    /** Returns a redirect (or aborts) when this edit is not allowed, otherwise null. */
    private function blocked(Request $request, User $user): ?RedirectResponse
    {
        if ($request->user()->is($user)) {
            return redirect()->route('users.index')->with('error', 'You cannot change your own roles.');
        }

        if ($user->isSuperAdmin() && ! $request->user()->isSuperAdmin()) {
            abort(403);
        }

        return null;
    }
}
