<?php

namespace App\Http\Controllers;

use App\Models\SoilScan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SoilScanController extends Controller
{
    public function index()
    {
        $scans = SoilScan::latest()->get();
        return view('soil_scans.index', compact('scans'));
    }

    public function create()
    {
        return view('soil_scans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'soil_image' => 'required|image|mimes:jpg,jpeg,png|max:4096',
            'latitude'   => 'nullable|numeric',
            'longitude'  => 'nullable|numeric',
        ]);

        // Save image
        $path = $request->file('soil_image')->store('soil_images', 'public');

        // TODO: here later we will call satellite API + AI model
        // For now, we simulate simple analysis:
        $soilType = 'Loam';
        $moisture = 'Medium';
        $health   = 75;
        $recommendations = "Soil is moderately healthy. Consider adding organic matter and balanced NPK fertilizer.";

        $scan = SoilScan::create([
            'image_path'     => $path,
            'latitude'       => $request->latitude,
            'longitude'      => $request->longitude,
            'soil_type'      => $soilType,
            'moisture_level' => $moisture,
            'health_score'   => $health,
            'recommendations'=> $recommendations,
        ]);

        return redirect()
            ->route('soil-scans.show', $scan->id)
            ->with('success', 'Soil scan created successfully!');
    }

    public function show(SoilScan $soilScan)
    {
        return view('soil_scans.show', compact('soilScan'));
    }
}
