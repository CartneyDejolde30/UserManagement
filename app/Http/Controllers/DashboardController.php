<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use App\Models\LoginHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard.index', [
            'totalUsers' => User::count(),
            'activeUsers' => User::where('status', 'active')->count(),
            'inactiveUsers' => User::where('status', 'inactive')->count(),
            'administrators' => User::where('role', 'administrator')->count(),
            'staff' => User::where('role', 'staff')->count(),
            'regularUsers' => User::where('role', 'user')->count(),
            'recentUsers' => User::latest()->take(6)->get(),
            'recentLogins' => LoginHistory::with('user')->latest('logged_in_at')->take(6)->get(),
            'recentActivities' => AuditLog::with('user')->latest()->take(6)->get(),
            'monthlyRegistrations' => User::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, count(*) as total')
                ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
                ->groupBy('month')
                ->orderBy('month')
                ->pluck('total', 'month'),
            'roleDistribution' => User::select('role', DB::raw('count(*) as total'))->groupBy('role')->pluck('total', 'role'),
            'statusDistribution' => User::select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status'),
        ]);
    }
}
