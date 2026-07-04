<x-layouts.guest title="Register" subtitle="Create your account">
    <form method="POST" action="{{ route('register') }}" data-prevent-double-submit>
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="first_name">First Name</label>
                <input id="first_name" name="first_name" value="{{ old('first_name') }}" class="form-control @error('first_name') is-invalid @enderror" required>
                @include('partials.input-error', ['name' => 'first_name'])
            </div>
            <div class="col-md-6">
                <label class="form-label" for="last_name">Last Name</label>
                <input id="last_name" name="last_name" value="{{ old('last_name') }}" class="form-control @error('last_name') is-invalid @enderror" required>
                @include('partials.input-error', ['name' => 'last_name'])
            </div>
            <div class="col-12">
                <label class="form-label" for="username">Username</label>
                <input id="username" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" required>
                @include('partials.input-error', ['name' => 'username'])
            </div>
            <div class="col-12">
                <label class="form-label" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                @include('partials.input-error', ['name' => 'email'])
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password">Password</label>
                <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" required>
                @include('partials.input-error', ['name' => 'password'])
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required>
            </div>
        </div>
        <button class="btn btn-primary w-100 mt-4" type="submit"><i class="bi bi-person-plus me-2"></i>Register</button>
        <p class="text-center text-secondary small mt-4 mb-0">Already registered? <a href="{{ route('login') }}">Login</a></p>
    </form>
</x-layouts.guest>
