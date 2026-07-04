<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserService
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function create(array $data, ?UploadedFile $photo = null): User
    {
        return DB::transaction(function () use ($data, $photo) {
            $data['name'] = trim($data['first_name'].' '.$data['last_name']);

            if ($photo) {
                $data['profile_photo_path'] = $photo->store('profile-photos', 'public');
            }

            $role = $data['role'] ?? 'user';
            unset($data['profile_photo']);

            $user = User::create($data);
            $this->syncPrimaryRole($user, $role);
            $this->auditLogger->record('user.created', $user, "Created user {$user->email}");

            return $user;
        });
    }

    public function update(User $user, array $data, ?UploadedFile $photo = null): User
    {
        return DB::transaction(function () use ($user, $data, $photo) {
            $data['name'] = trim($data['first_name'].' '.$data['last_name']);

            if ($photo) {
                $this->deletePhoto($user);
                $data['profile_photo_path'] = $photo->store('profile-photos', 'public');
            }

            if (blank($data['password'] ?? null)) {
                unset($data['password']);
            }

            $role = $data['role'] ?? $user->role;
            unset($data['profile_photo']);

            $oldRole = $user->role;
            $user->update($data);
            $this->syncPrimaryRole($user, $role);

            $this->auditLogger->record('user.updated', $user, "Updated user {$user->email}");

            if ($oldRole !== $role) {
                $this->auditLogger->record('role.changed', $user, "Changed role from {$oldRole} to {$role}");
            }

            return $user;
        });
    }

    public function delete(User $user): void
    {
        $user->delete();
        $this->auditLogger->record('user.deleted', $user, "Deleted user {$user->email}");
    }

    public function restore(User $user): void
    {
        $user->restore();
        $this->auditLogger->record('user.restored', $user, "Restored user {$user->email}");
    }

    public function forceDelete(User $user): void
    {
        $this->deletePhoto($user);
        $email = $user->email;
        $user->forceDelete();
        $this->auditLogger->record('user.force_deleted', null, "Permanently deleted user {$email}");
    }

    public function deletePhoto(User $user): void
    {
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }
    }

    public function syncPrimaryRole(User $user, string $roleName): void
    {
        $role = Role::firstOrCreate(
            ['name' => $roleName],
            ['display_name' => Str::headline(str_replace('_', ' ', $roleName))]
        );

        $user->roles()->sync([$role->id]);
        $user->forceFill(['role' => $roleName])->save();
    }
}
