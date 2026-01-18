<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    /**
     * Display a listing of users
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'super_admin') {
            $users = User::with('company')->latest()->paginate(20);
            $companies = Company::where('status', 'active')->get();
        } elseif ($user->role === 'admin') {
            $users = User::where('company_id', $user->company_id)
                ->where('role', 'staff')
                ->latest()
                ->paginate(20);
            $companies = null;
        } else {
            abort(403, 'Unauthorized access.');
        }

        return view('users.index', compact('users', 'companies'));
    }

    /**
     * Show admins list (Super Admin only)
     */
    public function admins()
    {
        $users = User::where('role', 'admin')
            ->with('company')
            ->latest()
            ->paginate(20);

        return view('users.admins', compact('users'));
    }

    /**
     * Show staff list (Super Admin only)
     */
    public function staff()
    {
        $users = User::where('role', 'staff')
            ->with('company')
            ->latest()
            ->paginate(20);

        return view('users.staff', compact('users'));
    }

    // ========== STAFF MANAGEMENT (System Admin) ==========

    /**
     * Display staff list for System Admin
     */
    public function staffIndex()
    {
        $user = auth()->user();
        $staff = User::where('company_id', $user->company_id)
            ->where('role', 'staff')
            ->latest()
            ->paginate(20);

        return view('staff.index', compact('staff'));
    }

    /**
     * Show form to create staff
     */
    public function staffCreate()
    {
        return view('staff.create');
    }

    /**
     * Store new staff member
     */
    public function staffStore(Request $request)
    {
        $currentUser = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['password', 'password_confirmation', 'profile_picture']);
        $data['password'] = Hash::make($request->password);
        $data['company_id'] = $currentUser->company_id;
        $data['role'] = 'staff';
        $data['status'] = 'active';

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('profile-pictures', 'public');
        }

        $newUser = User::create($data);

        $this->activityLogService->logUserCreated($newUser->id, $currentUser->id);

        return redirect()->route('staff.index')
            ->with('success', 'Staff member created successfully.');
    }

    /**
     * Show form to edit staff
     */
    public function staffEdit(User $user)
    {
        $currentUser = auth()->user();

        // Ensure staff belongs to current admin's company
        if ($user->company_id !== $currentUser->company_id) {
            abort(403, 'Unauthorized access.');
        }

        return view('staff.edit', compact('user'));
    }

    /**
     * Update staff member
     */
    public function staffUpdate(Request $request, User $user)
    {
        $currentUser = auth()->user();

        // Ensure staff belongs to current admin's company
        if ($user->company_id !== $currentUser->company_id) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['password', 'password_confirmation', 'profile_picture']);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('profile-pictures', 'public');
        }

        $user->update($data);

        return redirect()->route('staff.index')
            ->with('success', 'Staff member updated successfully.');
    }

    /**
     * Delete staff member
     */
    public function staffDestroy(User $user)
    {
        $currentUser = auth()->user();

        // Ensure staff belongs to current admin's company
        if ($user->company_id !== $currentUser->company_id) {
            abort(403, 'Unauthorized access.');
        }

        $user->delete();

        return redirect()->route('staff.index')
            ->with('success', 'Staff member deleted successfully.');
    }

    // ========== ORIGINAL METHODS ==========

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $user = auth()->user();

        if ($user->role === 'super_admin') {
            $companies = Company::where('status', 'active')->get();
            $roles = ['super_admin', 'admin', 'staff'];
        } elseif ($user->role === 'admin') {
            $companies = null;
            $roles = ['staff'];
        } else {
            abort(403, 'Unauthorized access.');
        }

        return view('users.create', compact('companies', 'roles'));
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $currentUser = auth()->user();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];

        if ($currentUser->role === 'super_admin') {
            $rules['role'] = 'required|in:super_admin,admin,staff';
            $rules['company_id'] = 'required_unless:role,super_admin|exists:companies,id';
        } else {
            $rules['role'] = 'in:staff';
        }

        $request->validate($rules);

        $data = $request->except(['password', 'password_confirmation', 'profile_picture']);
        $data['password'] = Hash::make($request->password);

        // Set company_id for admins creating staff
        if ($currentUser->role === 'admin') {
            $data['company_id'] = $currentUser->company_id;
            $data['role'] = 'staff';
        }

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('profile-pictures', 'public');
        }

        $newUser = User::create($data);

        $this->activityLogService->logUserCreated($newUser->id, $currentUser->id);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user
     */
    public function show(User $user)
    {
        $currentUser = auth()->user();

        // Check access
        if ($currentUser->role !== 'super_admin') {
            if ($currentUser->role === 'admin' && $user->company_id !== $currentUser->company_id) {
                abort(403, 'Unauthorized access.');
            } elseif ($currentUser->role === 'staff' && $user->id !== $currentUser->id) {
                abort(403, 'Unauthorized access.');
            }
        }

        $user->load('company');

        $stats = [
            'soil_scans' => $user->soilScans()->count(),
            'plant_scans' => $user->plantScans()->count(),
            'recent_activity' => $user->activityLogs()->latest()->take(10)->get(),
        ];

        return view('users.show', compact('user', 'stats'));
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit(User $user)
    {
        $currentUser = auth()->user();

        // Check access
        if ($currentUser->role !== 'super_admin') {
            if ($currentUser->role === 'admin' && $user->company_id !== $currentUser->company_id) {
                abort(403, 'Unauthorized access.');
            } elseif ($currentUser->role === 'staff' && $user->id !== $currentUser->id) {
                abort(403, 'Unauthorized access.');
            }
        }

        if ($currentUser->role === 'super_admin') {
            $companies = Company::where('status', 'active')->get();
            $roles = ['super_admin', 'admin', 'staff'];
        } else {
            $companies = null;
            $roles = null;
        }

        return view('users.edit', compact('user', 'companies', 'roles'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        $currentUser = auth()->user();

        // Check access
        if ($currentUser->role !== 'super_admin') {
            if ($currentUser->role === 'admin' && $user->company_id !== $currentUser->company_id) {
                abort(403, 'Unauthorized access.');
            } elseif ($currentUser->role === 'staff' && $user->id !== $currentUser->id) {
                abort(403, 'Unauthorized access.');
            }
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];

        if ($currentUser->role === 'super_admin') {
            $rules['role'] = 'required|in:super_admin,admin,staff';
            $rules['company_id'] = 'required_unless:role,super_admin|exists:companies,id';
            $rules['status'] = 'required|in:active,inactive';
        }

        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8|confirmed';
        }

        $request->validate($rules);

        $data = $request->except(['password', 'password_confirmation', 'profile_picture']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('profile-pictures', 'public');
        }

        $user->update($data);

        return redirect()->route('users.show', $user)
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user
     */
    public function destroy(User $user)
    {
        $currentUser = auth()->user();

        // Only super admins and admins can delete users
        if ($currentUser->role !== 'super_admin' && $currentUser->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        // Admins can only delete staff from their company
        if ($currentUser->role === 'admin' && $user->company_id !== $currentUser->company_id) {
            abort(403, 'Unauthorized access.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}
