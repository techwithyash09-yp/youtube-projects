@if (session('success'))
    <div class="alert alert-success" role="status">
        <x-icon name="check" />
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error" role="alert">
        <x-icon name="warning" />
        <span>{{ session('error') }}</span>
    </div>
@endif
