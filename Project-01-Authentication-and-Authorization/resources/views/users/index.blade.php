<x-layouts.app title="User roles">
    <x-slot:subtitle>Decide which role each user has.</x-slot:subtitle>
    <x-slot:actions>
        @can('create users')
            <a href="{{ route('users.create') }}" class="btn btn-primary"><x-icon name="plus" /> Add user</a>
        @endcan
    </x-slot:actions>

    <div class="card card-flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>User</th><th>Roles</th><th>Joined</th><th class="right">Actions</th></tr>
                </thead>
                <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <div class="person">
                                <span class="avatar">{{ $user->initials() }}</span>
                                <div><strong>{{ $user->name }}</strong>@if ($user->is(auth()->user()))<span class="badge badge-green">You</span>@endif<br><small class="muted">{{ $user->email }}</small></div>
                            </div>
                        </td>
                        <td>
                            <div class="chips">
                                @forelse ($user->roles as $role)
                                    <span class="badge badge-primary">{{ $role->name }}</span>
                                @empty
                                    <span class="muted">No role</span>
                                @endforelse
                            </div>
                        </td>
                        <td>{{ $user->created_at?->format('d M Y') }}</td>
                        <td class="right">
                            <div class="actions">
                                @can('assign roles')
                                    @if ($user->is(auth()->user()))
                                        <span class="muted">—</span>
                                    @elseif ($user->isSuperAdmin() && ! auth()->user()->isSuperAdmin())
                                        <span class="muted"><x-icon name="lock" class="icon-xs" /> Locked</span>
                                    @else
                                        <a href="{{ route('users.edit', $user) }}" class="btn btn-light btn-sm"><x-icon name="edit" /> Assign roles</a>
                                    @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">No users found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
</x-layouts.app>
