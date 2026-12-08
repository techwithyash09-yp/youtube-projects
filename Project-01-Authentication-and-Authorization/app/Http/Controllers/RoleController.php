<?php

namespace App\Http\Controllers;

use App\Support\Access;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * CRUD for roles. A role is a named bundle of permissions ("Manager" = view roles + view users ...).
 */
class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::withCount('users')->with('permissions')->orderBy('name')->paginate(10);

        return view('roles.index', compact('roles'));
    }

    public function create(): View
    {
        return view('roles.create', [
            'groups'   => $this->permissionGroups(),
            'selected' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['name' => Str::of((string) $request->input('name'))->squish()->toString()]);

        $data = $request->validate([
            'name'          => ['required', 'string', 'min:3', 'max:50', Rule::unique('roles', 'name')->where('guard_name', 'web')],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')->where('guard_name', 'web')],
        ]);

        $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }

    public function edit(Role $role): View|RedirectResponse
    {
        if ($role->name === Access::SUPER_ADMIN) {
            return $this->superAdminLocked();
        }

        return view('roles.edit', [
            'role'     => $role,
            'groups'   => $this->permissionGroups(),
            'selected' => $role->permissions->pluck('name')->all(),
            'locked'   => Access::isSystemRole($role->name),   // name cannot be changed
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        if ($role->name === Access::SUPER_ADMIN) {
            return $this->superAdminLocked();
        }

        $rules = [
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')->where('guard_name', 'web')],
        ];

        // System roles keep their name; custom roles may be renamed.
        if (! Access::isSystemRole($role->name)) {
            $request->merge(['name' => Str::of((string) $request->input('name'))->squish()->toString()]);
            $rules['name'] = ['required', 'string', 'min:3', 'max:50', Rule::unique('roles', 'name')->where('guard_name', 'web')->ignore($role->id)];
        }

        $data = $request->validate($rules);

        if (isset($data['name'])) {
            $role->update(['name' => $data['name']]);
        }

        // syncPermissions = make the role have EXACTLY these permissions (adds new, removes unticked).
        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if (Access::isSystemRole($role->name)) {
            return redirect()->route('roles.index')->with('error', 'Built-in roles cannot be deleted.');
        }

        $count = $role->users()->count();
        if ($count > 0) {
            return redirect()->route('roles.index')
                ->with('error', "This role is still assigned to {$count} user(s). Move them to another role first.");
        }

        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }

    /**
     * Permissions grouped by what they are about, for the checkbox boxes:
     * "view roles", "edit roles" => group "roles".
     *
     * @return Collection<string, Collection<int, Permission>>
     */
    private function permissionGroups(): Collection
    {
        return Permission::orderBy('name')->get()
            ->groupBy(fn (Permission $p) => str_contains($p->name, ' ') ? Str::after($p->name, ' ') : 'other')
            ->sortKeys();
    }

    private function superAdminLocked(): RedirectResponse
    {
        return redirect()->route('roles.index')
            ->with('error', 'The Super Admin role is locked. It always has full access.');
    }
}
