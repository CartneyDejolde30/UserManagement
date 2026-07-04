<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} | User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-body">
    <div class="admin-shell">
        @include('partials.sidebar')
        @include('partials.mobile-nav')

        <div class="admin-main">
            @include('partials.topbar')

            <main class="container-fluid px-3 px-lg-4 py-4">
                @include('partials.flash')

                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-4">
                    <div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb small mb-2">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                @isset($breadcrumb)
                                    <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumb }}</li>
                                @endisset
                            </ol>
                        </nav>
                        <h1 class="h3 fw-bold mb-0">{{ $heading ?? $title ?? 'Dashboard' }}</h1>
                    </div>
                    {{ $actions ?? '' }}
                </div>

                {{ $slot }}
            </main>

            <footer class="admin-footer small text-secondary">
                <span>&copy; {{ date('Y') }} User Management System</span>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.auto-dismiss').forEach((alert) => {
            setTimeout(() => bootstrap.Alert.getOrCreateInstance(alert).close(), 4500);
        });

        document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
            form.addEventListener('submit', () => {
                form.querySelectorAll('button[type="submit"]').forEach((button) => {
                    button.disabled = true;
                    button.classList.add('disabled');
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
