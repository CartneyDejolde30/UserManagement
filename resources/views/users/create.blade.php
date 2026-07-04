<x-layouts.app title="Create User" heading="Create User" breadcrumb="Create User">
    <x-slot:actions>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
    </x-slot:actions>

    <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data" data-prevent-double-submit>
        @csrf
        @include('users._form')
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('users.index') }}" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save User</button>
        </div>
    </form>
</x-layouts.app>
