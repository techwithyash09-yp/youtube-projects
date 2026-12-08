<x-layouts.app title="Edit role">
    <x-slot:actions>
        <a href="{{ route('roles.index') }}" class="btn btn-light"><x-icon name="back" /> Back</a>
    </x-slot:actions>

    <div class="card">
        <form method="POST" action="{{ route('roles.update', $role) }}" class="form">
            @csrf @method('PUT')
            @include('roles._form')
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update role</button>
            </div>
        </form>
    </div>
</x-layouts.app>
