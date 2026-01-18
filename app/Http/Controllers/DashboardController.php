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

        return view('dashboard.super-admin', compact('stats', 'recent_activities'));
    }


    /**
     * System Admin Dashboard
     */
    protected function systemAdminDashboard()
    {
        $user = auth()->user();
        $companyId = $user->company_id;

        $stats = [
            'total_staff' => User::where('company_id', $companyId)
                ->where('role', 'staff')
                ->count(),
            'total_soil_scans' => SoilScan::where('company_id', $companyId)->count(),
            'total_plant_scans' => PlantScan::where('company_id', $companyId)->count(),
            'recent_scans_count' => SoilScan::where('company_id', $companyId)
                ->where('created_at', '>=', now()->subDays(7))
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

        return view('dashboard.system-admin', compact(
            'stats',
            'recentSoilScans',
            'recentPlantScans',
            'staff'
        ));
    }

    /**
     * Staff Dashboard
     */
    protected function staffDashboard()
    {
        $user = auth()->user();

        $stats = [
            'my_soil_scans' => SoilScan::where('user_id', $user->id)->count(),
            'my_plant_scans' => PlantScan::where('user_id', $user->id)->count(),
            'recent_scans_count' => SoilScan::where('user_id', $user->id)
                ->where('created_at', '>=', now()->subDays(7))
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

        return view('dashboard.staff', compact(
            'stats',
            'recentSoilScans',
            'recentPlantScans'
        ));
    }
}
