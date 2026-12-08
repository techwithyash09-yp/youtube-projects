<x-layouts.app title="Permissions">
    <x-slot:subtitle>A permission is one single thing a user may do.</x-slot:subtitle>
    <x-slot:actions>
        @can('create permissions')
            <a href="{{ route('permissions.create') }}" class="btn btn-primary"><x-icon name="plus" /> New permission</a>
        @endcan
    </x-slot:actions>

    <div class="card card-flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Permission</th><th>Used by roles</th><th>Created</th><th class="right">Actions</th></tr>
                </thead>
                <tbody>
                @forelse ($permissions as $permission)
                    @php($isSystem = \App\Support\Access::isSystemPermission($permission->name))
                    <tr>
                        <td>
                            <strong>{{ $permission->name }}</strong>
                            @if ($isSystem)<span class="badge badge-amber"><x-icon name="lock" class="icon-xs" /> System</span>@endif
                        </td>
                        <td>{{ $permission->roles_count }}</td>
                        <td>{{ $permission->created_at?->format('d M Y') }}</td>
                        <td class="right">
                            <div class="actions">
                                @can('edit permissions')
                                    <a href="{{ route('permissions.edit', $permission) }}" class="btn btn-light btn-sm"><x-icon name="edit" /> {{ $isSystem ? 'View' : 'Edit' }}</a>
                                @endcan
                                @can('delete permissions')
                                    @unless ($isSystem)
                                        <form method="POST" action="{{ route('permissions.destroy', $permission) }}" data-confirm="Delete the permission “{{ $permission->name }}”? Roles lose it immediately.">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger-light btn-sm"><x-icon name="trash" /> Delete</button>
                                        </form>
                                    @endunless
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">No permissions found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $permissions->links() }}
    </div>
</x-layouts.app>
