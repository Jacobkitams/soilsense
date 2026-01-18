<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    protected $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    /**
     * Display a listing of companies
     */
    public function index()
    {
        $companies = Company::withCount(['users', 'soilScans', 'plantScans'])
            ->latest()
            ->paginate(20);

        return view('companies.index', compact('companies'));
    }

    /**
     * Show the form for creating a new company
     */
    public function create()
    {
        return view('companies.create');
    }

    /**
     * Store a newly created company
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('logo');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('company-logos', 'public');
        }

        $company = Company::create($data);

        $this->activityLogService->logCompanyCreated($company->id, auth()->id());

        return redirect()->route('companies.index')
            ->with('success', 'Company created successfully.');
    }

    /**
     * Display the specified company
     */
    public function show(Company $company)
    {
        $company->load(['users', 'soilScans', 'plantScans']);

        $stats = [
            'total_users' => $company->users()->count(),
            'total_soil_scans' => $company->soilScans()->count(),
            'total_plant_scans' => $company->plantScans()->count(),
            'recent_scans' => $company->soilScans()->where('created_at', '>=', now()->subDays(30))->count(),
        ];

        return view('companies.show', compact('company', 'stats'));
    }

    /**
     * Show the form for editing the specified company
     */
    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    /**
     * Update the specified company
     */
    public function update(Request $request, Company $company)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'status' => 'required|in:active,suspended',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('logo');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('company-logos', 'public');
        }

        $oldStatus = $company->status;
        $company->update($data);

        if ($oldStatus !== $company->status) {
            $this->activityLogService->logCompanyStatusChanged($company->id, $company->status, auth()->id());
        }

        return redirect()->route('companies.show', $company)
            ->with('success', 'Company updated successfully.');
    }

    /**
     * Remove the specified company
     */
    public function destroy(Company $company)
    {
        $company->delete();

        return redirect()->route('companies.index')
            ->with('success', 'Company deleted successfully.');
    }
}
