<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Services\AuditLogger;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = \App\Models\User::create($validated + [
            'name' => "{$validated['first_name']} {$validated['last_name']}",
            'role' => 'user',
            'status' => 'active',
        ]);

        if ($role = Role::where('name', 'user')->first()) {
            $user->roles()->sync([$role->id]);
        }

        event(new Registered($user));
        Auth::login($user);
        $this->auditLogger->record('user.registered', $user, "Registered account {$user->email}");

        return redirect()->route('dashboard')->with('success', 'Account created successfully.');
    }
}
