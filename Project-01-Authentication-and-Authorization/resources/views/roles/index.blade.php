<x-layouts.app title="Roles">
    <x-slot:subtitle>A role is a named bundle of permissions.</x-slot:subtitle>
    <x-slot:actions>
        @can('create roles')
            <a href="{{ route('roles.create') }}" class="btn btn-primary"><x-icon name="plus" /> New role</a>
        @endcan
    </x-slot:actions>

    <div class="card card-flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Role</th><th>Permissions</th><th>Users</th><th class="right">Actions</th></tr>
                </thead>
                <tbody>
                @forelse ($roles as $role)
                    @php($isSuper = $role->name === \App\Support\Access::SUPER_ADMIN)
                    @php($isSystem = \App\Support\Access::isSystemRole($role->name))
                    <tr>
                        <td>
                            <strong>{{ $role->name }}</strong>
                            @if ($isSystem)<span class="badge badge-amber"><x-icon name="lock" class="icon-xs" /> System</span>@endif
                        </td>
                        <td>
                            <div class="chips">
                                @if ($isSuper)
                                    <span class="badge badge-primary">Full access (bypasses every check)</span>
                                @else
                                    @forelse ($role->permissions->take(5) as $permission)
                                        <span class="badge badge-gray">{{ $permission->name }}</span>
                                    @empty
                                        <span class="muted">No permissions</span>
                                    @endforelse
                                    @if ($role->permissions->count() > 5)
                                        <span class="badge badge-gray">+{{ $role->permissions->count() - 5 }} more</span>
                                    @endif
                                @endif
                            </div>
                        </td>
                        <td>{{ $role->users_count }}</td>
                        <td class="right">
                            <div class="actions">
                                @if (! $isSuper)
                                    @can('edit roles')
                                        <a href="{{ route('roles.edit', $role) }}" class="btn btn-light btn-sm"><x-icon name="edit" /> Edit</a>
                                    @endcan
                                    @can('delete roles')
                                        @unless ($isSystem)
                                            <form method="POST" action="{{ route('roles.destroy', $role) }}" data-confirm="Delete the role “{{ $role->name }}”? This cannot be undone.">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger-light btn-sm"><x-icon name="trash" /> Delete</button>
                                            </form>
                                        @endunless
                                    @endcan
                                @else
                                    <span class="muted"><x-icon name="lock" class="icon-xs" /> Locked</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">No roles found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $roles->links() }}
    </div>
</x-layouts.app>
