<x-layouts.guest title="Reset Password" subtitle="Choose a new password">
    <form method="POST" action="{{ route('password.store') }}" data-prevent-double-submit>
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" class="form-control @error('email') is-invalid @enderror" required>
            @include('partials.input-error', ['name' => 'email'])
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" required>
            @include('partials.input-error', ['name' => 'password'])
        </div>
        <div class="mb-4">
            <label class="form-label" for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100" type="submit"><i class="bi bi-key me-2"></i>Reset Password</button>
    </form>
</x-layouts.guest>
