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

<aside class="admin-sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <span class="brand-mark"><i class="bi bi-shield-check"></i></span>
        <span class="fw-bold">User Admin</span>
    </a>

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

    <form method="POST" action="{{ route('logout') }}" class="mt-auto" data-prevent-double-submit>
        @csrf
        <button class="sidebar-link border-0 w-100 text-start" type="submit">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </button>
    </form>
</aside>
