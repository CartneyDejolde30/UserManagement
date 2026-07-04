<x-layouts.guest title="Login" subtitle="Sign in to continue">
    <form method="POST" action="{{ route('login') }}" data-prevent-double-submit>
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
            @include('partials.input-error', ['name' => 'email'])
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" required>
            @include('partials.input-error', ['name' => 'password'])
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>
            <a href="{{ route('password.request') }}" class="small">Forgot password?</a>
        </div>
        <button class="btn btn-primary w-100" type="submit"><i class="bi bi-box-arrow-in-right me-2"></i>Login</button>
        <p class="text-center text-secondary small mt-4 mb-0">Need an account? <a href="{{ route('register') }}">Register</a></p>
    </form>
</x-layouts.guest>
