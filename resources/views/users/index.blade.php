<x-layouts.app title="Users" heading="Users" breadcrumb="Users">
    @can('create', App\Models\User::class)
        <x-slot:actions>
            <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-2"></i>Add User</a>
        </x-slot:actions>
    @endcan

    <div class="content-card shadow-sm mb-4">
        <form method="GET" action="{{ route('users.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label" for="search">Live Search</label>
                <input id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name or email">
            </div>
            <div class="col-md-2">
                <label class="form-label" for="role">Role</label>
                <select id="role" name="role" class="form-select">
                    <option value="">All roles</option>
                    @foreach (['administrator' => 'Administrator', 'staff' => 'Staff', 'user' => 'User'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach (['active' => 'Active', 'inactive' => 'Inactive'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="sort">Sort</label>
                <select id="sort" name="sort" class="form-select">
                    <option value="newest" @selected(request('sort', 'newest') === 'newest')>Newest</option>
                    <option value="oldest" @selected(request('sort') === 'oldest')>Oldest</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-2"></i>Apply</button>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="registered_from">Registered From</label>
                <input id="registered_from" name="registered_from" type="date" value="{{ request('registered_from') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="registered_to">Registered To</label>
                <input id="registered_to" name="registered_to" type="date" value="{{ request('registered_to') }}" class="form-control">
            </div>
            <div class="col-md-2 d-grid">
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle me-2"></i>Reset</a>
            </div>
        </form>
    </div>

    <div class="content-card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>ID</th>
                        <th>Profile Photo</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th>Updated Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>
                            <td>{{ $user->id }}</td>
                            <td><img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="avatar avatar-sm"></td>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge text-bg-light text-capitalize">{{ $user->role }}</span></td>
                            <td><span class="badge {{ $user->status === 'active' ? 'text-bg-success' : 'text-bg-warning' }} text-capitalize">{{ $user->status }}</span></td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td>{{ $user->updated_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    @can('view', $user)
                                        <a href="{{ route('users.show', $user) }}" class="btn btn-outline-primary" title="View"><i class="bi bi-eye"></i></a>
                                    @endcan
                                    @can('update', $user)
                                        <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-success" title="Edit"><i class="bi bi-pencil"></i></a>
                                    @endcan
                                    @can('delete', $user)
                                        <button type="button" class="btn btn-outline-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteUser{{ $user->id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center text-secondary py-5">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </div>

    @foreach ($users as $user)
        @can('delete', $user)
            <div class="modal fade" id="deleteUser{{ $user->id }}" tabindex="-1" aria-labelledby="deleteUserLabel{{ $user->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title fs-5" id="deleteUserLabel{{ $user->id }}">Delete {{ $user->name }}?</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            This action will soft delete the user and hide the account from active user lists.
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <form method="POST" action="{{ route('users.destroy', $user) }}" data-prevent-double-submit>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-2"></i>Delete User</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endcan
    @endforeach

    @push('scripts')
        <script>
            const searchInput = document.getElementById('search');
            let searchTimer;
            searchInput?.addEventListener('input', () => {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => searchInput.form.requestSubmit(), 500);
            });
        </script>
    @endpush
</x-layouts.app>
