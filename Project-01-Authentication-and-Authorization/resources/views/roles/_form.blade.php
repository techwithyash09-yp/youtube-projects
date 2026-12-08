{{-- Shared by create + edit. Variables: $groups, $selected, optional $role, optional $locked --}}
@php
    $hasOld = session()->hasOldInput();
    $isLocked = $locked ?? false;
@endphp

<div class="field">
    <label class="label" for="name">Role name</label>
    <input id="name" class="input" type="text" name="name" value="{{ old('name', $role->name ?? '') }}"
           {{ $isLocked ? 'readonly' : 'required' }} placeholder="e.g. Editor">
    @if ($isLocked)<p class="hint">System roles keep their name.</p>@endif
    @error('name')<p class="error-text">{{ $message }}</p>@enderror
</div>

<div class="field">
    <span class="label">Permissions</span>
    <div class="perm-groups">
        @forelse ($groups as $group => $permissions)
            <div class="perm-group">
                <label class="perm-group-head check">
                    <input type="checkbox" data-select-group>
                    <strong>{{ ucfirst($group) }}</strong>
                </label>
                @foreach ($permissions as $permission)
                    <label class="check">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                            @checked($hasOld ? in_array($permission->name, old('permissions', []), true) : in_array($permission->name, $selected, true))>
                        <span>{{ $permission->name }}</span>
                    </label>
                @endforeach
            </div>
        @empty
            <p class="muted">No permissions exist yet. Create some first.</p>
        @endforelse
    </div>
    @error('permissions.*')<p class="error-text">{{ $message }}</p>@enderror
</div>
