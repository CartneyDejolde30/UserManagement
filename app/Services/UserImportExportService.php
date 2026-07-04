<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserImportExportService
{
    public function exportCsv($query, string $filename = 'users.csv'): StreamedResponse
    {
        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'First Name', 'Last Name', 'Username', 'Email', 'Contact', 'Gender', 'Role', 'Status', 'Email Verified', 'Created At']);

            $query->clone()->orderBy('id')->chunk(500, function ($users) use ($handle) {
                foreach ($users as $user) {
                    fputcsv($handle, [
                        $user->id,
                        $user->first_name,
                        $user->last_name,
                        $user->username,
                        $user->email,
                        $user->contact_number,
                        $user->gender,
                        $user->role,
                        $user->status,
                        $user->email_verified_at?->toDateTimeString(),
                        $user->created_at?->toDateTimeString(),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function import(UploadedFile $file, UserService $userService): int
    {
        $handle = fopen($file->getRealPath(), 'r');
        $headers = array_map(fn ($value) => Str::slug((string) $value, '_'), fgetcsv($handle) ?: []);
        $count = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($headers, $row);

            if (! is_array($data) || blank($data['email'] ?? null)) {
                continue;
            }

            $payload = [
                'first_name' => $data['first_name'] ?? 'Imported',
                'last_name' => $data['last_name'] ?? 'User',
                'username' => $data['username'] ?? Str::slug(Str::before($data['email'], '@')).'-'.Str::random(5),
                'email' => $data['email'],
                'password' => Hash::make($data['password'] ?? Str::password(12)),
                'gender' => $data['gender'] ?: null,
                'birthdate' => $data['birthdate'] ?: null,
                'contact_number' => $data['contact_number'] ?? null,
                'address' => $data['address'] ?? null,
                'role' => $data['role'] ?? 'user',
                'status' => $data['status'] ?? 'active',
                'email_verified_at' => ! empty($data['email_verified_at']) ? now() : null,
            ];

            if (User::where('email', $payload['email'])->orWhere('username', $payload['username'])->exists()) {
                continue;
            }

            $userService->create($payload);
            $count++;
        }

        fclose($handle);

        return $count;
    }
}
