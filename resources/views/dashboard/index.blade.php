<x-layouts.app title="Dashboard" heading="Dashboard">
    @php
        $cards = [
            ['label' => 'Total Users', 'value' => $totalUsers, 'icon' => 'bi-people', 'color' => 'primary'],
            ['label' => 'Active Users', 'value' => $activeUsers, 'icon' => 'bi-person-check', 'color' => 'success'],
            ['label' => 'Inactive Users', 'value' => $inactiveUsers, 'icon' => 'bi-person-dash', 'color' => 'warning'],
            ['label' => 'Administrators', 'value' => $administrators, 'icon' => 'bi-shield-lock', 'color' => 'danger'],
            ['label' => 'Regular Users', 'value' => $regularUsers, 'icon' => 'bi-person', 'color' => 'primary'],
        ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach ($cards as $card)
            <div class="col-12 col-sm-6 col-xl">
                <div class="stat-card shadow-sm">
                    <div class="stat-icon text-bg-{{ $card['color'] }}"><i class="bi {{ $card['icon'] }}"></i></div>
                    <div>
                        <div class="text-secondary small">{{ $card['label'] }}</div>
                        <div class="fs-3 fw-bold">{{ number_format($card['value']) }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="content-card shadow-sm">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="h5 fw-bold mb-0">Recently Registered Users</h2>
            <a href="{{ route('users.index', ['sort' => 'newest']) }}" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentUsers as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="avatar avatar-sm">
                                    <div>
                                        <div class="fw-semibold">{{ $user->name }}</div>
                                        <div class="small text-secondary">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge text-bg-light text-capitalize">{{ $user->role }}</span></td>
                            <td><span class="badge {{ $user->status === 'active' ? 'text-bg-success' : 'text-bg-warning' }} text-capitalize">{{ $user->status }}</span></td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-4">No users yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
