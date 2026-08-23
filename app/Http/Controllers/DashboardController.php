<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\SoilScan;
use App\Models\PlantScan;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard based on user role
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'super_admin') {
            return $this->superAdminDashboard();
        } elseif ($user->role === 'admin') {
            return $this->systemAdminDashboard();
        } else {
            return $this->staffDashboard();
        }
    }

    private function superAdminDashboard()
    {
        $stats = [
            'total_companies' => \App\Models\Company::count(),
            'active_companies' => \App\Models\Company::where('status', 'active')->count(),
            'total_soil_scans' => \App\Models\SoilScan::count(),
            'recent_soil_scans' => \App\Models\SoilScan::whereMonth('created_at', now()->month)->count(),
            'total_plant_scans' => \App\Models\PlantScan::count(),
            'recent_plant_scans' => \App\Models\PlantScan::whereMonth('created_at', now()->month)->count(),
            'total_users' => \App\Models\User::count(),
            'total_admins' => \App\Models\User::where('role', 'admin')->count(),
            'total_staff' => \App\Models\User::where('role', 'staff')->count(),
        ];

        $recent_activities = \App\Models\ActivityLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        $recent_scans = $this->buildRecentScans(SoilScan::query(), PlantScan::query());

        return view('dashboard.super-admin', compact('stats', 'recent_activities', 'recent_scans'));
    }


    /**
     * System Admin Dashboard
     */
    protected function systemAdminDashboard()
    {
        $user = auth()->user();
        $companyId = $user->company_id;

        $stats = [
            // Keys below must match what dashboard/system-admin.blade.php
            // actually reads ($stats['active_staff'], ['recent_soil_scans'],
            // ['recent_plant_scans']) — this whole block was previously
            // using different key names than the view, so every one of
            // these silently rendered as 0 via the `?? 0` fallback.
            'total_staff' => User::where('company_id', $companyId)
                ->where('role', 'staff')
                ->count(),
            'active_staff' => User::where('company_id', $companyId)
                ->where('role', 'staff')
                ->where('status', 'active')
                ->count(),
            'total_soil_scans' => SoilScan::where('company_id', $companyId)->count(),
            'recent_soil_scans' => SoilScan::where('company_id', $companyId)
                ->whereMonth('created_at', now()->month)
                ->count(),
            'total_plant_scans' => PlantScan::where('company_id', $companyId)->count(),
            'recent_plant_scans' => PlantScan::where('company_id', $companyId)
                ->whereMonth('created_at', now()->month)
                ->count(),
        ];

        $recentSoilScans = SoilScan::with('user')
            ->where('company_id', $companyId)
            ->latest()
            ->take(10)
            ->get();

        $recentPlantScans = PlantScan::with('user')
            ->where('company_id', $companyId)
            ->latest()
            ->take(10)
            ->get();

        $staff = User::where('company_id', $companyId)
            ->where('role', 'staff')
            ->latest()
            ->take(10)
            ->get();

        // Was previously missing entirely, so this panel always rendered
        // its empty state regardless of how much real activity there was.
        $recent_activities = ActivityLog::with('user')
            ->where('company_id', $companyId)
            ->latest()
            ->take(10)
            ->get();

        $recent_scans = $this->buildRecentScans(
            SoilScan::where('company_id', $companyId),
            PlantScan::where('company_id', $companyId)
        );

        return view('dashboard.system-admin', compact(
            'stats',
            'recentSoilScans',
            'recentPlantScans',
            'staff',
            'recent_activities',
            'recent_scans'
        ));
    }

    /**
     * Staff Dashboard
     */
    protected function staffDashboard()
    {
        $user = auth()->user();

        $mySoilScans = SoilScan::where('user_id', $user->id)->count();
        $myPlantScans = PlantScan::where('user_id', $user->id)->count();

        $stats = [
            // Keys below must match what dashboard/staff.blade.php actually
            // reads ($stats['my_scans'], ['soil_scans'], ['recent_soil'],
            // ['plant_scans'], ['recent_plant']) — this whole block was
            // previously using different key names than the view, so every
            // stat card silently rendered 0 regardless of real scan counts.
            'my_scans' => $mySoilScans + $myPlantScans,
            'soil_scans' => $mySoilScans,
            'recent_soil' => SoilScan::where('user_id', $user->id)
                ->whereMonth('created_at', now()->month)
                ->count(),
            'plant_scans' => $myPlantScans,
            'recent_plant' => PlantScan::where('user_id', $user->id)
                ->whereMonth('created_at', now()->month)
                ->count(),
        ];

        $recentSoilScans = SoilScan::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        $recentPlantScans = PlantScan::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        // The view expects $recent_scans (a merged, scan_type-tagged
        // collection) — it was previously never given that variable at
        // all, so its "Recent Scans" section silently never rendered.
        $recent_scans = $this->buildRecentScans(
            SoilScan::where('user_id', $user->id),
            PlantScan::where('user_id', $user->id)
        );

        return view('dashboard.staff', compact(
            'stats',
            'recentSoilScans',
            'recentPlantScans',
            'recent_scans'
        ));
    }

    /**
     * Merge soil + plant scans from the given (already-scoped) query
     * builders into one collection, each tagged with a scan_type so the
     * shared recent-scans view partial can render and link them uniformly.
     */
    private function buildRecentScans($soilQuery, $plantQuery, int $limit = 8)
    {
        $soil = $soilQuery->with('user')->latest()->take($limit)->get()
            ->each(fn ($scan) => $scan->scan_type = 'soil');

        $plant = $plantQuery->with('user')->latest()->take($limit)->get()
            ->each(fn ($scan) => $scan->scan_type = 'plant');

        return $soil->concat($plant)->sortByDesc('created_at')->take($limit)->values();
    }
}
