<?php

namespace App\Http\Controllers;

use App\Support\Access;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;

/**
 * CRUD for permissions.
 *
 * A permission is just a name, like "view roles" or "publish posts".
 * Who is allowed to call each method is decided in routes/web.php (permission middleware).
 */
class PermissionController extends Controller
{
    public function index(): View
    {
        $permissions = Permission::withCount('roles')->orderBy('name')->paginate(10);

        return view('permissions.index', compact('permissions'));
    }

    public function create(): View
    {
        return view('permissions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeName($request);

        $data = $request->validate([
            'name' => [
                'required', 'string', 'min:3', 'max:100',
                Rule::unique('permissions', 'name')->where('guard_name', 'web'),
            ],
        ]);

        Permission::create(['name' => $data['name'], 'guard_name' => 'web']);

        return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
    }

    public function edit(Permission $permission): View
    {
        return view('permissions.edit', [
            'permission' => $permission,
            'locked'     => Access::isSystemPermission($permission->name),
        ]);
    }

    public function update(Request $request, Permission $permission): RedirectResponse
    {
        if (Access::isSystemPermission($permission->name)) {
            return redirect()->route('permissions.index')
                ->with('error', 'Built-in permissions cannot be renamed because the application checks them by name.');
        }

        $this->normalizeName($request);

        $data = $request->validate([
            'name' => [
                'required', 'string', 'min:3', 'max:100',
                Rule::unique('permissions', 'name')->where('guard_name', 'web')->ignore($permission->id),
            ],
        ]);

        $permission->update(['name' => $data['name']]);

        return redirect()->route('permissions.index')->with('success', 'Permission updated successfully.');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        if (Access::isSystemPermission($permission->name)) {
            return redirect()->route('permissions.index')
                ->with('error', 'Built-in permissions cannot be deleted because the application checks them by name.');
        }

        $permission->delete();   // the role_has_permissions rows are removed automatically (cascade)

        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully.');
    }

    /** "  Publish   Posts " -> "publish posts"  (one clean, lowercase style for every permission) */
    private function normalizeName(Request $request): void
    {
        $request->merge([
            'name' => Str::of((string) $request->input('name'))->squish()->lower()->toString(),
        ]);
    }
}
