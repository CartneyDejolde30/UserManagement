<x-layouts.app title="Profile" heading="Profile" breadcrumb="Profile">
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
            <div class="content-card shadow-sm">
                <h2 class="h5 fw-bold mb-3">Account Details</h2>
                <div class="row g-3">
                    <div class="col-md-6"><div class="info-label">Username</div><div class="fw-semibold">{{ $user->username }}</div></div>
                    <div class="col-md-6"><div class="info-label">Email</div><div class="fw-semibold">{{ $user->email }}</div></div>
                    <div class="col-md-6"><div class="info-label">Role</div><div class="fw-semibold text-capitalize">{{ $user->role }}</div></div>
                    <div class="col-md-6"><div class="info-label">Status</div><div class="fw-semibold text-capitalize">{{ $user->status }}</div></div>
                    <div class="col-md-6"><div class="info-label">Registered</div><div class="fw-semibold">{{ $user->created_at->format('M d, Y') }}</div></div>
                    <div class="col-md-6"><div class="info-label">Last Updated</div><div class="fw-semibold">{{ $user->updated_at->format('M d, Y') }}</div></div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
