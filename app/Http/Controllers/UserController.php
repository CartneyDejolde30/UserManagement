<?php

namespace App\Http\Controllers;

use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Models\User;
use App\Models\Role;
use App\Services\UserImportExportService;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
        private readonly UserImportExportService $importExportService
    ) {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $users = $this->filteredQuery($request)
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('users.create', ['roles' => Role::orderBy('display_name')->get()]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->userService->create($request->validated(), $request->file('profile_photo'));

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function show(User $user): View
    {
        Gate::authorize('view', $user);

        return view('users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return view('users.edit', ['user' => $user, 'roles' => Role::orderBy('display_name')->get()]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->userService->update($user, $request->validated(), $request->file('profile_photo'));

        return redirect()->route('users.show', $user)->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        $this->userService->delete($user);

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    public function restore(int $user): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($user);
        Gate::authorize('restore', $user);

        $this->userService->restore($user);

        return redirect()->route('users.index', ['trashed' => 'with'])->with('success', 'User restored successfully.');
    }

    public function forceDelete(int $user): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($user);
        Gate::authorize('forceDelete', $user);

        $this->userService->forceDelete($user);

        return redirect()->route('users.index', ['trashed' => 'only'])->with('success', 'User permanently deleted.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $validated = $request->validate([
            'action' => ['required', 'in:delete,activate,deactivate'],
            'users' => ['required', 'array'],
            'users.*' => ['integer', 'exists:users,id'],
        ]);

        $users = User::whereIn('id', $validated['users'])
            ->whereKeyNot(auth()->id())
            ->get();

        foreach ($users as $user) {
            match ($validated['action']) {
                'delete' => $this->userService->delete($user),
                'activate' => $user->update(['status' => 'active']),
                'deactivate' => $user->update(['status' => 'inactive']),
            };
        }

        return back()->with('success', 'Bulk action completed successfully.');
    }

    public function export(Request $request, string $format)
    {
        Gate::authorize('viewAny', User::class);

        $query = $this->filteredQuery($request);

        if ($format === 'csv') {
            return $this->importExportService->exportCsv($query);
        }

        if ($format === 'excel') {
            return response()->view('users.export', ['users' => $query->get()])
                ->header('Content-Type', 'application/vnd.ms-excel')
                ->header('Content-Disposition', 'attachment; filename="users.xls"');
        }

        abort_unless($format === 'pdf', 404);

        return view('users.print', ['users' => $query->get(), 'print' => false]);
    }

    public function print(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        return view('users.print', ['users' => $this->filteredQuery($request)->get(), 'print' => true]);
    }

    public function import(Request $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $validated = $request->validate([
            'import_file' => ['required', 'file', 'mimes:csv,txt,xls,xlsx', 'max:4096'],
        ]);

        $count = $this->importExportService->import($validated['import_file'], $this->userService);

        return back()->with('success', "{$count} users imported successfully.");
    }

    private function filteredQuery(Request $request)
    {
        return User::query()
            ->with('roles')
            ->when($request->input('trashed') === 'with', fn ($query) => $query->withTrashed())
            ->when($request->input('trashed') === 'only', fn ($query) => $query->onlyTrashed())
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($query) use ($search) {
                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('contact_number', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('gender'), fn ($query) => $query->where('gender', $request->gender))
            ->when($request->filled('registered_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->registered_from))
            ->when($request->filled('registered_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->registered_to))
            ->when(
                $request->sort === 'oldest',
                fn ($query) => $query->oldest(),
                fn ($query) => $query->latest()
            );
    }
}
