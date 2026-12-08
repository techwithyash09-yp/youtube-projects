<x-layouts.app title="Dashboard">
    <x-slot:subtitle>Hello, {{ auth()->user()->name }}. Here is what your account can do.</x-slot:subtitle>

    <div class="grid grid-3">
        @can('view users')
            <div class="card stat"><span class="stat-icon"><x-icon name="users" /></span><div><small>Users</small><strong>{{ $stats['users'] }}</strong></div></div>
        @endcan
        @can('view roles')
            <div class="card stat"><span class="stat-icon"><x-icon name="shield" /></span><div><small>Roles</small><strong>{{ $stats['roles'] }}</strong></div></div>
        @endcan
        @can('view permissions')
            <div class="card stat"><span class="stat-icon"><x-icon name="key" /></span><div><small>Permissions</small><strong>{{ $stats['permissions'] }}</strong></div></div>
        @endcan
    </div>

    <div class="grid grid-2">
        <div class="card">
            <h3 class="card-title">Your roles</h3>
            <div class="chips">
                @forelse ($roles as $role)
                    <span class="badge badge-primary">{{ $role }}</span>
                @empty
                    <span class="muted">No role assigned.</span>
                @endforelse
            </div>

            <h3 class="card-title spaced">Your permissions</h3>
            <div class="chips">
                @forelse ($permissions as $permission)
                    <span class="badge badge-gray">{{ $permission }}</span>
                @empty
                    <span class="muted">None. You can only see this dashboard. Ask an administrator for a bigger role.</span>
                @endforelse
            </div>
        </div>

        <div class="card">
            <h3 class="card-title">Modules</h3>
            <ul class="modules">
                @foreach ([
                    ['Roles', 'view roles', 'roles.index', 'shield'],
                    ['Permissions', 'view permissions', 'permissions.index', 'key'],
                    ['User roles', 'view users', 'users.index', 'users'],
                ] as [$label, $ability, $route, $icon])
                    <li>
                        <x-icon :name="$icon" />
                        <span>{{ $label }}</span>
                        @can($ability)
                            <a href="{{ route($route) }}" class="badge badge-green">Open</a>
                        @else
                            <span class="badge badge-gray"><x-icon name="lock" class="icon-xs" /> Locked</span>
                        @endcan
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</x-layouts.app>
