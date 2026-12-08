<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        // A Super Admin has no permission rows (it bypasses the checks), so for display
        // purposes we simply list every permission that exists.
        $permissions = $user->isSuperAdmin()
            ? Permission::orderBy('name')->pluck('name')
            : $user->getAllPermissions()->pluck('name')->sort()->values();

        return view('dashboard', [
            'roles'       => $user->roles->pluck('name'),
            'permissions' => $permissions,
            'stats'       => [
                'users'       => User::count(),
                'roles'       => Role::count(),
                'permissions' => Permission::count(),
            ],
        ]);
    }
}
