<x-layouts.app title="Settings" heading="Settings" breadcrumb="Settings">
    <div class="content-card shadow-sm">
        <h2 class="h5 fw-bold mb-3">Settings</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Application Name</label>
                <input class="form-control" value="{{ config('app.name') }}" disabled>
            </div>
            <div class="col-md-6">
                <label class="form-label">Environment</label>
                <input class="form-control text-capitalize" value="{{ config('app.env') }}" disabled>
            </div>
        </div>
    </div>
</x-layouts.app>
