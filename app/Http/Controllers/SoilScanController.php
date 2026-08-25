<?php

namespace App\Http\Controllers;

use App\Models\SoilScan;
use App\Services\ExifService;
use App\Services\SoilAnalysisService;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SoilScanController extends Controller
{
    protected $exifService;
    protected $soilAnalysisService;
    protected $activityLogService;

    public function __construct(
        ExifService $exifService,
        SoilAnalysisService $soilAnalysisService,
        ActivityLogService $activityLogService
    ) {
        $this->exifService = $exifService;
        $this->soilAnalysisService = $soilAnalysisService;
        $this->activityLogService = $activityLogService;
    }

    /**
     * Display a listing of soil scans
     */
    public function index()
    {
        $user = auth()->user();

        // Super Admin sees all scans
        if ($user->role === 'super_admin') {
            $scans = SoilScan::with(['user', 'company'])
                ->latest()
                ->paginate(20);
        }
        // System Admin sees only their company's scans
        elseif ($user->role === 'admin') {
            $scans = SoilScan::with('user')
                ->where('company_id', $user->company_id)
                ->latest()
                ->paginate(20);
        }
        // Staff sees only their own scans
        else {
            $scans = SoilScan::where('user_id', $user->id)
                ->latest()
                ->paginate(20);
        }

        return view('soil-scans.index', compact('scans'));
    }

    /**
     * Show the form for creating a new soil scan
     */
    public function create()
    {
        return view('soil-scans.create');
    }

    /**
     * Store a newly created soil scan
     */
    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required|array|min:1|max:3',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:10240',
            'device_latitude' => 'nullable|numeric',
            'device_longitude' => 'nullable|numeric',
        ]);

        $user = auth()->user();

        // Store every image (up to 3); image_path keeps the first one so any
        // code still reading that single column carries on working unchanged.
        $imagePaths = collect($request->file('images'))
            ->map(fn ($file) => $file->store('soil-scans', 'public'))
            ->values()
            ->all();

        $fullPaths = array_map(
            fn ($path) => storage_path('app/public/' . $path),
            $imagePaths
        );

        // Extract GPS from EXIF — try each photo until one actually has it
        $photoLat = $photoLon = null;
        foreach ($fullPaths as $path) {
            $exifGPS = $this->exifService->extractGPS($path);
            if (($exifGPS['latitude'] ?? null) && ($exifGPS['longitude'] ?? null)) {
                $photoLat = $exifGPS['latitude'];
                $photoLon = $exifGPS['longitude'];
                break;
            }
        }

        // Get device GPS
        $deviceLat = $request->input('device_latitude');
        $deviceLon = $request->input('device_longitude');

        // Verify location match
        $locationVerified = false;
        if ($photoLat && $photoLon && $deviceLat && $deviceLon) {
            $locationVerified = $this->exifService->verifyLocationMatch(
                $photoLat,
                $photoLon,
                $deviceLat,
                $deviceLon
            );
        }

        // Use best available coordinates
        $latitude = $photoLat ?? $deviceLat;
        $longitude = $photoLon ?? $deviceLon;

        // Run AI analysis (over every photo at once, for a more reliable read)
        $analysis = $this->soilAnalysisService->analyzeSoil($fullPaths, $latitude, $longitude);

        // Reject images that the AI vision check determined aren't soil at all
        if (!$analysis['is_soil_image']) {
            foreach ($imagePaths as $path) {
                Storage::disk('public')->delete($path);
            }

            $detected = $analysis['detected_content'] ?: 'something other than soil';

            return back()
                ->withInput()
                ->withErrors(['images' => "This doesn't look like a soil photo (detected: {$detected}). Please upload a clear photo of soil."]);
        }

        // Create soil scan record
        $scan = SoilScan::create([
            'user_id' => $user->id,
            'company_id' => $user->company_id,
            'image_path' => $imagePaths[0],
            'image_paths' => $imagePaths,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'photo_latitude' => $photoLat,
            'photo_longitude' => $photoLon,
            'device_latitude' => $deviceLat,
            'device_longitude' => $deviceLon,
            'location_verified' => $locationVerified,
            'soil_type' => $analysis['soil_type'],
            'nitrogen_estimate' => $analysis['nitrogen_estimate'],
            'phosphorus_estimate' => $analysis['phosphorus_estimate'],
            'potassium_estimate' => $analysis['potassium_estimate'],
            'moisture_estimate' => $analysis['moisture_estimate'],
            'health_score' => $analysis['health_score'],
            'confidence_level' => $analysis['confidence_level'],
            'recommendations' => $analysis['recommendations'],
            'analysis_result' => $analysis['analysis_result'],
        ]);

        // Log activity
        $this->activityLogService->logSoilScanCreated($scan->id, $user->id);

        return redirect()->route('soil-scans.show', $scan)
            ->with('success', 'Soil scan completed successfully!');
    }

    /**
     * Display the specified soil scan
     */
    public function show(SoilScan $soilScan)
    {
        $user = auth()->user();

        // Check access permissions
        if (!$user->isSuperAdmin()) {
            if ($user->isAdmin() && $soilScan->company_id !== $user->company_id) {
                abort(403, 'Unauthorized access.');
            } elseif ($user->isStaff() && $soilScan->user_id !== $user->id) {
                abort(403, 'Unauthorized access.');
            }
        }

        $soilScan->load(['user', 'company']);

        return view('soil-scans.show', compact('soilScan'));
    }

    /**
     * Remove the specified soil scan
     */
    public function destroy(SoilScan $soilScan)
    {
        $user = auth()->user();

        // Only admins and super admins can delete
        if (!$user->isSuperAdmin() && !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        // Check company access for admins
        if ($user->isAdmin() && $soilScan->company_id !== $user->company_id) {
            abort(403, 'Unauthorized access.');
        }

        // Delete every image file belonging to this scan (not just the first)
        foreach ($soilScan->allImagePaths() as $path) {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $soilScan->delete();

        return redirect()->route('soil-scans.index')
            ->with('success', 'Soil scan deleted successfully.');
    }
}
