<x-layouts.app title="Edit User" heading="Edit User" breadcrumb="Edit User">
    <x-slot:actions>
        <a href="{{ route('users.show', $user) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
    </x-slot:actions>

    <form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data" data-prevent-double-submit>
        @csrf
        @method('PUT')
        @include('users._form', ['user' => $user])
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('users.show', $user) }}" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Update User</button>
        </div>
    </form>
</x-layouts.app>
