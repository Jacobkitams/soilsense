<?php

namespace App\Http\Controllers;

use App\Models\PlantScan;
use App\Services\PlantHealthEstimator;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlantScanController extends Controller
{
    protected $plantHealthEstimator;
    protected $activityLogService;

    public function __construct(
        PlantHealthEstimator $plantHealthEstimator,
        ActivityLogService $activityLogService
    ) {
        $this->plantHealthEstimator = $plantHealthEstimator;
        $this->activityLogService = $activityLogService;
    }

    /**
     * Display a listing of plant scans
     */
    public function index()
    {
        $user = auth()->user();

        // Super Admin sees all scans
        if ($user->role === 'super_admin') {
            $scans = PlantScan::with(['user', 'company'])
                ->latest()
                ->paginate(20);
        }
        // System Admin sees only their company's scans
        elseif ($user->role === 'admin') {
            $scans = PlantScan::with('user')
                ->where('company_id', $user->company_id)
                ->latest()
                ->paginate(20);
        }
        // Staff sees only their own scans
        else {
            $scans = PlantScan::where('user_id', $user->id)
                ->latest()
                ->paginate(20);
        }

        return view('plant-scans.index', compact('scans'));
    }

    /**
     * Show the form for creating a new plant scan
     */
    public function create()
    {
        $plantTypes = ['Maize', 'Tomato', 'Cassava', 'Potato', 'Beans', 'Rice', 'Wheat', 'Other'];
        $growthStages = ['Seedling', 'Vegetative', 'Flowering', 'Fruiting', 'Mature'];

        return view('plant-scans.create', compact('plantTypes', 'growthStages'));
    }

    /**
     * Store a newly created plant scan
     */
    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required|array|min:1|max:3',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:5120',
            // Optional now — leave it blank and the AI identifies the species itself.
            'plant_type' => 'nullable|string|max:255',
            'growth_stage' => 'nullable|string|max:255',
            'plant_label' => 'nullable|string|max:255',
            'symptoms' => 'nullable|string|max:2000',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $user = auth()->user();

        // Store every image (up to 3); image_path keeps the first one so any
        // code still reading that single column carries on working unchanged.
        $imagePaths = collect($request->file('images'))
            ->map(fn ($file) => $file->store('plant-scans', 'public'))
            ->values()
            ->all();

        $fullPaths = array_map(
            fn ($path) => storage_path('app/public/' . $path),
            $imagePaths
        );

        // Run AI analysis (Groq vision call over all photos at once, with an
        // automatic keyword-heuristic fallback baked into the estimator if
        // the API is unreachable)
        $analysis = $this->plantHealthEstimator->analyzeImages(
            $fullPaths,
            $request->input('plant_type'),
            $request->input('growth_stage'),
            $request->input('symptoms')
        );

        // Create plant scan record
        $scan = PlantScan::create([
            'user_id' => $user->id,
            'company_id' => $user->company_id,
            'image_path' => $imagePaths[0],
            'image_paths' => $imagePaths,
            'plant_type' => $request->input('plant_type'), // exactly what the user typed, or null — never overwritten
            'identified_plant' => $analysis['identified_plant'],
            'identification_confidence' => $analysis['identification_confidence'],
            'growth_stage' => $request->input('growth_stage'),
            'plant_label' => $request->input('plant_label'),
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude'),
            'detected_issue' => $analysis['detected_issue'],
            'confidence_percentage' => $analysis['confidence_percentage'],
            'severity_level' => $analysis['severity_level'],
            'likely_cause' => $analysis['likely_cause'],
            'recommendations' => $analysis['recommendations'],
            'analysis_result' => $analysis['analysis_result'],
            'source' => $analysis['source'],
        ]);

        // Log activity
        $this->activityLogService->logPlantScanCreated($scan->id, $user->id);

        return redirect()->route('plant-scans.show', $scan)
            ->with('success', 'Plant scan completed successfully!');
    }

    /**
     * Display the specified plant scan
     */
    public function show(PlantScan $plantScan)
    {
        $user = auth()->user();

        // Check access permissions
        if (!$user->isSuperAdmin()) {
            if ($user->isAdmin() && $plantScan->company_id !== $user->company_id) {
                abort(403, 'Unauthorized access.');
            } elseif ($user->isStaff() && $plantScan->user_id !== $user->id) {
                abort(403, 'Unauthorized access.');
            }
        }

        $plantScan->load(['user', 'company']);

        return view('plant-scans.show', compact('plantScan'));
    }

    /**
     * Remove the specified plant scan
     */
    public function destroy(PlantScan $plantScan)
    {
        $user = auth()->user();

        // Only admins and super admins can delete
        if (!$user->isSuperAdmin() && !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        // Check company access for admins
        if ($user->isAdmin() && $plantScan->company_id !== $user->company_id) {
            abort(403, 'Unauthorized access.');
        }

        // Delete every image file belonging to this scan (not just the first)
        foreach ($plantScan->allImagePaths() as $path) {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $plantScan->delete();

        return redirect()->route('plant-scans.index')
            ->with('success', 'Plant scan deleted successfully.');
    }
}
