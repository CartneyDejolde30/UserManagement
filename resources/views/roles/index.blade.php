<x-layouts.app title="Roles" heading="Roles & Permissions" breadcrumb="Roles">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="content-card shadow-sm">
                <h2 class="h5 fw-bold mb-3">Create Role</h2>
                <form method="POST" action="{{ route('roles.store') }}" data-prevent-double-submit>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="display_name">Display Name</label>
                        <input id="display_name" name="display_name" value="{{ old('display_name') }}" class="form-control @error('display_name') is-invalid @enderror" required>
                        @include('partials.input-error', ['name' => 'display_name'])
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="name">Slug</label>
                        <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @include('partials.input-error', ['name' => 'name'])
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="description">Description</label>
                        <textarea id="description" name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <div class="fw-semibold mb-2">Permissions</div>
                        @foreach ($permissions as $group => $items)
                            <div class="small text-secondary text-uppercase fw-semibold mt-3 mb-2">{{ $group }}</div>
                            @foreach ($items as $permission)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}" id="permission-create-{{ $permission->id }}">
                                    <label class="form-check-label" for="permission-create-{{ $permission->id }}">{{ $permission->display_name }}</label>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                    <button class="btn btn-primary w-100" type="submit"><i class="bi bi-plus-circle me-2"></i>Create Role</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="content-card shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Role</th>
                                <th>Users</th>
                                <th>Permissions</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $role)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $role->display_name }}</div>
                                        <div class="small text-secondary">{{ $role->name }}</div>
                                    </td>
                                    <td>{{ $role->users_count }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($role->permissions->take(5) as $permission)
                                                <span class="badge text-bg-light">{{ $permission->display_name }}</span>
                                            @endforeach
                                            @if ($role->permissions->count() > 5)
                                                <span class="badge text-bg-secondary">+{{ $role->permissions->count() - 5 }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#editRole{{ $role->id }}"><i class="bi bi-pencil"></i></button>
                                            <form method="POST" action="{{ route('roles.destroy', $role) }}" data-prevent-double-submit>
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-outline-danger" type="submit" @disabled($role->is_system || $role->users_count > 0)><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-secondary py-5">No roles found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @foreach ($roles as $role)
        <div class="modal fade" id="editRole{{ $role->id }}" tabindex="-1" aria-labelledby="editRoleLabel{{ $role->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('roles.update', $role) }}" data-prevent-double-submit>
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h2 class="modal-title fs-5" id="editRoleLabel{{ $role->id }}">Edit {{ $role->display_name }}</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Display Name</label>
                                    <input name="display_name" value="{{ $role->display_name }}" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Slug</label>
                                    <input name="name" value="{{ $role->name }}" class="form-control" required @disabled($role->is_system)>
                                    @if ($role->is_system)
                                        <input type="hidden" name="name" value="{{ $role->name }}">
                                    @endif
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" rows="2" class="form-control">{{ $role->description }}</textarea>
                                </div>
                                <div class="col-12">
                                    <div class="fw-semibold mb-2">Permissions</div>
                                    <div class="row g-2">
                                        @foreach ($permissions as $group => $items)
                                            <div class="col-md-6">
                                                <div class="small text-secondary text-uppercase fw-semibold mb-2">{{ $group }}</div>
                                                @foreach ($items as $permission)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}" id="permission-{{ $role->id }}-{{ $permission->id }}" @checked($role->permissions->contains($permission))>
                                                        <label class="form-check-label" for="permission-{{ $role->id }}-{{ $permission->id }}">{{ $permission->display_name }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-light" type="button" data-bs-dismiss="modal">Cancel</button>
                            <button class="btn btn-primary" type="submit"><i class="bi bi-save me-2"></i>Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</x-layouts.app>
