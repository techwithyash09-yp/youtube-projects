<x-layouts.app title="Edit permission">
    <x-slot:actions>
        <a href="{{ route('permissions.index') }}" class="btn btn-light"><x-icon name="back" /> Back</a>
    </x-slot:actions>

    <div class="card card-narrow">
        <form method="POST" action="{{ route('permissions.update', $permission) }}" class="form">
            @csrf @method('PUT')
            <div class="field">
                <label class="label" for="name">Permission name</label>
                <input id="name" class="input" type="text" name="name" value="{{ old('name', $permission->name) }}" {{ $locked ? 'readonly' : 'required' }}>
                @if ($locked)
                    <p class="hint">This is a built-in permission. The application checks it by name, so it cannot be renamed.</p>
                @endif
                @error('name')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            @unless ($locked)
                <div class="form-actions"><button type="submit" class="btn btn-primary">Update permission</button></div>
            @endunless
        </form>
    </div>
</x-layouts.app>
