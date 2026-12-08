{{-- Variables: $roles, $selected --}}
@php($hasOld = session()->hasOldInput())
            <div class="field">
                <span class="label">Roles</span>
                <div class="role-options">
                    @foreach ($roles as $role)
                        <label class="role-option">
                            <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                @checked($hasOld ? in_array($role->name, old('roles', []), true) : in_array($role->name, $selected, true))>
                            <span>
                                <strong>{{ $role->name }}</strong>
                                <small>
                                    @if ($role->name === \App\Support\Access::SUPER_ADMIN)
                                        Full access
                                    @else
                                        {{ $role->permissions->count() }} {{ \Illuminate\Support\Str::plural('permission', $role->permissions->count()) }}
                                    @endif
                                </small>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('roles.*')<p class="error-text">{{ $message }}</p>@enderror
            </div>

