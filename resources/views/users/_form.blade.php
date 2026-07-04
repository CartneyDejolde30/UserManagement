@php
    $isEdit = isset($user);
    $roleOptions = isset($roles) ? $roles->pluck('display_name', 'name')->all() : ['super_administrator' => 'Super Administrator', 'administrator' => 'Administrator', 'staff' => 'Staff', 'user' => 'User'];
    $statuses = ['active' => 'Active', 'inactive' => 'Inactive'];
@endphp

<div class="row g-4">
    <div class="col-lg-8">
        <div class="content-card shadow-sm">
            <h2 class="h5 fw-bold mb-3">Personal Information</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="first_name">First Name</label>
                    <input id="first_name" name="first_name" value="{{ old('first_name', $user->first_name ?? '') }}" class="form-control @error('first_name') is-invalid @enderror" required>
                    @include('partials.input-error', ['name' => 'first_name'])
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="last_name">Last Name</label>
                    <input id="last_name" name="last_name" value="{{ old('last_name', $user->last_name ?? '') }}" class="form-control @error('last_name') is-invalid @enderror" required>
                    @include('partials.input-error', ['name' => 'last_name'])
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="username">Username</label>
                    <input id="username" name="username" value="{{ old('username', $user->username ?? '') }}" class="form-control @error('username') is-invalid @enderror" required>
                    @include('partials.input-error', ['name' => 'username'])
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" required>
                    @include('partials.input-error', ['name' => 'email'])
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="gender">Gender</label>
                    <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
                        <option value="">Select gender</option>
                        @foreach (['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('gender', $user->gender ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @include('partials.input-error', ['name' => 'gender'])
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="birthdate">Birthdate</label>
                    <input id="birthdate" name="birthdate" type="date" value="{{ old('birthdate', isset($user) && $user->birthdate ? $user->birthdate->format('Y-m-d') : '') }}" class="form-control @error('birthdate') is-invalid @enderror">
                    @include('partials.input-error', ['name' => 'birthdate'])
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="contact_number">Contact Number</label>
                    <input id="contact_number" name="contact_number" value="{{ old('contact_number', $user->contact_number ?? '') }}" class="form-control @error('contact_number') is-invalid @enderror">
                    @include('partials.input-error', ['name' => 'contact_number'])
                </div>
                <div class="col-12">
                    <label class="form-label" for="address">Address</label>
                    <textarea id="address" name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $user->address ?? '') }}</textarea>
                    @include('partials.input-error', ['name' => 'address'])
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="content-card shadow-sm mb-4">
            <h2 class="h5 fw-bold mb-3">Account Settings</h2>
            <div class="mb-3">
                <label class="form-label" for="role">Role</label>
               <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}"
                            @selected(old('role', $user->role ?? '') == $role->name)>
                            {{ $role->display_name }}
                        </option>
                    @endforeach
                </select>
                @include('partials.input-error', ['name' => 'role'])
            </div>
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" role="switch" id="email_verified" name="email_verified" value="1" @checked(old('email_verified', isset($user) ? $user->hasVerifiedEmail() : true))>
                <label class="form-check-label" for="email_verified">Email Verified</label>
            </div>
            <div class="mb-3">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $user->status ?? 'active') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @include('partials.input-error', ['name' => 'status'])
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" {{ $isEdit ? '' : 'required' }}>
                <div class="form-text">{{ $isEdit ? 'Leave blank to keep the current password.' : 'Minimum 8 characters.' }}</div>
                @include('partials.input-error', ['name' => 'password'])
            </div>
            <div class="mb-0">
                <label class="form-label" for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="form-control">
            </div>
        </div>

        <div class="content-card shadow-sm">
            <h2 class="h5 fw-bold mb-3">Profile Photo</h2>
            @if ($isEdit)
                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="avatar avatar-xl mb-3">
            @endif
            <input id="profile_photo" name="profile_photo" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="form-control @error('profile_photo') is-invalid @enderror">
            <div class="form-text">JPG, JPEG, or PNG. Maximum 2 MB.</div>
            @include('partials.input-error', ['name' => 'profile_photo'])
        </div>
    </div>
</div>
