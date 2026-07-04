<?php

namespace App\Http\Controllers;

use App\Http\Requests\Roles\StoreRoleRequest;
use App\Http\Requests\Roles\UpdateRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function index(): View
    {
        Gate::authorize('create', \App\Models\User::class);

        return view('roles.index', [
            'roles' => Role::withCount('users')->with('permissions')->latest()->get(),
            'permissions' => Permission::orderBy('group')->orderBy('display_name')->get()->groupBy('group'),
        ]);
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $role = Role::create($request->safe()->except('permissions'));
        $role->permissions()->sync($request->input('permissions', []));

        $this->auditLogger->record('role.created', $role, "Created role {$role->display_name}");

        return back()->with('success', 'Role created successfully.');
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $role->update($request->safe()->except('permissions'));
        $role->permissions()->sync($request->input('permissions', []));

        $this->auditLogger->record('role.updated', $role, "Updated role {$role->display_name}");

        return back()->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        Gate::authorize('create', \App\Models\User::class);

        if ($role->is_system || $role->users()->exists()) {
            return back()->with('warning', 'System roles and roles assigned to users cannot be deleted.');
        }

        $name = $role->display_name;
        $role->delete();
        $this->auditLogger->record('role.deleted', null, "Deleted role {$name}");

        return back()->with('success', 'Role deleted successfully.');
    }
}
