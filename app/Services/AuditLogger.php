<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditLogger
{
    public function record(string $action, ?Model $auditable = null, ?string $description = null, array $properties = []): AuditLog
    {
        $request = request();

        return AuditLog::create([
            'user_id' => auth()->id(),
            'auditable_type' => $auditable?->getMorphClass(),
            'auditable_id' => $auditable?->getKey(),
            'action' => $action,
            'description' => $description,
            'ip_address' => $request instanceof Request ? $request->ip() : null,
            'user_agent' => $request instanceof Request ? (string) $request->userAgent() : null,
            'properties' => $properties,
        ]);
    }
}
