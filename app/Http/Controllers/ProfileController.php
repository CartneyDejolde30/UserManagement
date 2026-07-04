<?php

namespace App\Http\Controllers;

use App\Services\AuditLogger;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
        private readonly AuditLogger $auditLogger
    ) {
    }

    public function show(Request $request): View
    {
        return view('profile.show', [
            'user' => $request->user()->load('loginHistories'),
            'loginHistories' => $request->user()->loginHistories()->latest('logged_in_at')->paginate(10),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'alpha_dash', 'max:255', 'unique:users,username,'.$user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'gender' => ['nullable', 'in:male,female,other'],
            'birthdate' => ['nullable', 'date', 'before:today'],
            'contact_number' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:1000'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $validated['role'] = $user->role;
        $validated['status'] = $user->status;
        $validated['email_verified_at'] = $validated['email'] === $user->email ? $user->email_verified_at : null;

        $this->userService->update($user, $validated, $request->file('profile_photo'));

        return back()->with('success', 'Profile updated successfully.');
    }

    public function password(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => Hash::make($validated['password'])]);
        $this->auditLogger->record('password.changed', $request->user(), 'Changed account password');

        return back()->with('success', 'Password changed successfully.');
    }
}
