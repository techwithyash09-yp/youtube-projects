<x-layouts.app title="New role">
    <x-slot:actions>
        <a href="{{ route('roles.index') }}" class="btn btn-light"><x-icon name="back" /> Back</a>
    </x-slot:actions>

    <div class="card">
        <form method="POST" action="{{ route('roles.store') }}" class="form">
            @csrf
            @include('roles._form')
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save role</button>
            </div>
        </form>
    </div>
</x-layouts.app>
