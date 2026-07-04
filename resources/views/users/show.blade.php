<x-layouts.app title="View User" heading="{{ $user->name }}" breadcrumb="View User">
    <x-slot:actions>
        <div class="d-flex gap-2">
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
            @can('update', $user)
                <a href="{{ route('users.edit', $user) }}" class="btn btn-primary"><i class="bi bi-pencil me-2"></i>Edit</a>
            @endcan
        </div>
    </x-slot:actions>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="content-card shadow-sm text-center">
                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="avatar avatar-profile mb-3">
                <h2 class="h4 fw-bold mb-1">{{ $user->name }}</h2>
                <p class="text-secondary mb-3">{{ $user->email }}</p>
                <div class="d-flex justify-content-center gap-2">
                    <span class="badge text-bg-primary text-capitalize">{{ $user->role }}</span>
                    <span class="badge {{ $user->status === 'active' ? 'text-bg-success' : 'text-bg-warning' }} text-capitalize">{{ $user->status }}</span>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="content-card shadow-sm mb-4">
                <h2 class="h5 fw-bold mb-3">Personal Information</h2>
                <div class="row g-3">
                    <div class="col-md-6"><div class="info-label">First Name</div><div class="fw-semibold">{{ $user->first_name }}</div></div>
                    <div class="col-md-6"><div class="info-label">Last Name</div><div class="fw-semibold">{{ $user->last_name }}</div></div>
                    <div class="col-md-6"><div class="info-label">Username</div><div class="fw-semibold">{{ $user->username }}</div></div>
                    <div class="col-md-6"><div class="info-label">Gender</div><div class="fw-semibold text-capitalize">{{ $user->gender ?? 'Not set' }}</div></div>
                    <div class="col-md-6"><div class="info-label">Birthdate</div><div class="fw-semibold">{{ $user->birthdate?->format('M d, Y') ?? 'Not set' }}</div></div>
                    <div class="col-md-6"><div class="info-label">Contact Number</div><div class="fw-semibold">{{ $user->contact_number ?? 'Not set' }}</div></div>
                    <div class="col-12"><div class="info-label">Address</div><div class="fw-semibold">{{ $user->address ?? 'Not set' }}</div></div>
                </div>
            </div>

            <div class="content-card shadow-sm">
                <h2 class="h5 fw-bold mb-3">Account Information</h2>
                <div class="row g-3">
                    <div class="col-md-6"><div class="info-label">Role</div><div class="fw-semibold text-capitalize">{{ $user->role }}</div></div>
                    <div class="col-md-6"><div class="info-label">Status</div><div class="fw-semibold text-capitalize">{{ $user->status }}</div></div>
                    <div class="col-md-6"><div class="info-label">Registration Date</div><div class="fw-semibold">{{ $user->created_at->format('M d, Y h:i A') }}</div></div>
                    <div class="col-md-6"><div class="info-label">Last Updated</div><div class="fw-semibold">{{ $user->updated_at->format('M d, Y h:i A') }}</div></div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
