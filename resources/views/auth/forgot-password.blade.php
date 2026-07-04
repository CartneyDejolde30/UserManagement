<x-layouts.guest title="Forgot Password" subtitle="Request a reset link">
    <form method="POST" action="{{ route('password.email') }}" data-prevent-double-submit>
        @csrf
        <div class="mb-4">
            <label class="form-label" for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
            @include('partials.input-error', ['name' => 'email'])
        </div>
        <button class="btn btn-primary w-100" type="submit"><i class="bi bi-envelope me-2"></i>Send Reset Link</button>
        <p class="text-center text-secondary small mt-4 mb-0"><a href="{{ route('login') }}">Back to login</a></p>
    </form>
</x-layouts.guest>
