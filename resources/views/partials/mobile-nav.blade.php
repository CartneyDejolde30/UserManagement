@php
    $items = [
        ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'route' => 'dashboard', 'active' => 'dashboard'],
        ['label' => 'Users', 'icon' => 'bi-people', 'route' => 'users.index', 'active' => 'users.index'],
        ['label' => 'Add User', 'icon' => 'bi-person-plus', 'route' => 'users.create', 'active' => 'users.create', 'can' => ['create', App\Models\User::class]],
        ['label' => 'Roles', 'icon' => 'bi-person-gear', 'route' => 'roles.index', 'active' => 'roles.*'],
        ['label' => 'Profile', 'icon' => 'bi-person-circle', 'route' => 'profile.show', 'active' => 'profile.*'],
        ['label' => 'Settings', 'icon' => 'bi-gear', 'route' => 'settings.index', 'active' => 'settings.*'],
    ];
@endphp

<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title h5 fw-bold" id="mobileMenuLabel">User Admin</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <nav class="sidebar-nav">
            @foreach ($items as $item)
                @if (! isset($item['can']) || auth()->user()->can(...$item['can']))
                    <a class="sidebar-link {{ request()->routeIs($item['active']) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                        <i class="bi {{ $item['icon'] }}"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endif
            @endforeach
        </nav>
    </div>
</div>
