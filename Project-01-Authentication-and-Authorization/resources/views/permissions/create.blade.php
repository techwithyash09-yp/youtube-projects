<x-layouts.app title="New permission">
    <x-slot:actions>
        <a href="{{ route('permissions.index') }}" class="btn btn-light"><x-icon name="back" /> Back</a>
    </x-slot:actions>

    <div class="card card-narrow">
        <form method="POST" action="{{ route('permissions.store') }}" class="form">
            @csrf
            <div class="field">
                <label class="label" for="name">Permission name</label>
                <input id="name" class="input" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="e.g. publish posts">
                <p class="hint">Tip: use “action subject”, like <code>view reports</code>. It is saved in lowercase.</p>
                @error('name')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div class="form-actions"><button type="submit" class="btn btn-primary">Save permission</button></div>
        </form>
    </div>
</x-layouts.app>
