<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $permissions = collect([
            ['users.view', 'View Users', 'Users'],
            ['users.create', 'Create Users', 'Users'],
            ['users.update', 'Update Users', 'Users'],
            ['users.delete', 'Delete Users', 'Users'],
            ['users.restore', 'Restore Users', 'Users'],
            ['roles.manage', 'Manage Roles', 'Roles'],
            ['audit.view', 'View Audit Logs', 'Audit'],
            ['profile.manage', 'Manage Profile', 'Profile'],
        ])->mapWithKeys(function ($permission) {
            return [
                $permission[0] => Permission::updateOrCreate(
                    ['name' => $permission[0]],
                    ['display_name' => $permission[1], 'group' => $permission[2]]
                ),
            ];
        });

        $roles = [
            'super_administrator' => ['Super Administrator', $permissions->keys()->all()],
            'administrator' => ['Administrator', ['users.view', 'users.create', 'users.update', 'users.delete', 'users.restore', 'roles.manage', 'audit.view', 'profile.manage']],
            'staff' => ['Staff', ['users.view', 'users.create', 'users.update', 'profile.manage']],
            'user' => ['User', ['profile.manage']],
        ];

        foreach ($roles as $name => [$displayName, $rolePermissions]) {
            $role = Role::updateOrCreate(
                ['name' => $name],
                ['display_name' => $displayName, 'is_system' => true]
            );
            $role->permissions()->sync($permissions->only($rolePermissions)->pluck('id'));
        }

        $users = [
            [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'name' => 'Super Admin',
                'username' => 'superadmin',
                'email' => 'superadmin@example.com',
                'role' => 'super_administrator',
            ],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'name' => 'Admin User',
                'username' => 'admin',
                'email' => 'admin@example.com',
                'role' => 'administrator',
            ],
            [
                'first_name' => 'Staff',
                'last_name' => 'User',
                'name' => 'Staff User',
                'username' => 'staff',
                'email' => 'staff@example.com',
                'role' => 'staff',
            ],
            [
                'first_name' => 'Normal',
                'last_name' => 'User',
                'name' => 'Normal User',
                'username' => 'user',
                'email' => 'user@example.com',
                'role' => 'user',
            ],
        ];

        foreach ($users as $user) {
            $createdUser = User::updateOrCreate(
                ['email' => $user['email']],
                $user + [
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'gender' => 'other',
                    'birthdate' => '1995-01-01',
                    'contact_number' => '555-0100',
                    'address' => 'Sample business address',
                    'status' => 'active',
                ]
            );
            $createdUser->roles()->sync([Role::where('name', $createdUser->role)->value('id')]);
        }

        User::factory(24)->create()->each(function (User $user): void {
            $user->roles()->sync([Role::where('name', $user->role)->value('id')]);
        });
    }
}
