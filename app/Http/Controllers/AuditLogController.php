<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function __invoke(): View
    {
        Gate::authorize('create', \App\Models\User::class);

        return view('audit-logs.index', [
            'auditLogs' => AuditLog::with('user')->latest()->paginate(25),
        ]);
    }
}
