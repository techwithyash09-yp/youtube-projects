<x-layouts.app title="Assign roles">
    <x-slot:subtitle>{{ $user->name }} · {{ $user->email }}</x-slot:subtitle>
    <x-slot:actions>
        <a href="{{ route('users.index') }}" class="btn btn-light"><x-icon name="back" /> Back</a>
    </x-slot:actions>

    <div class="card">
        <form method="POST" action="{{ route('users.update', $user) }}" class="form">
            @csrf @method('PUT')

            @include('users._roles')

            <div class="form-actions"><button type="submit" class="btn btn-primary">Save roles</button></div>
        </form>
    </div>
</x-layouts.app>
