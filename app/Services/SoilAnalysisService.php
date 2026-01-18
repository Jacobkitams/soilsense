<?php

namespace App\Services;

class SoilAnalysisService
{
    /**
     * Analyze soil image and return estimated parameters
     * This is a mock implementation that will be replaced with actual AI model
     *
     * @param string $imagePath
     * @param float|null $latitude
     * @param float|null $longitude
     * @return array
     */
    public function analyzeSoil(string $imagePath, ?float $latitude = null, ?float $longitude = null): array
    {
        // Mock AI analysis - generates realistic random values
        // In production, this would call an actual ML model

        $nitrogen = $this->generateEstimate(20, 80, 2); // N: 20-80 mg/kg
        $phosphorus = $this->generateEstimate(10, 50, 2); // P: 10-50 mg/kg
        $potassium = $this->generateEstimate(50, 200, 2); // K: 50-200 mg/kg
        $moisture = $this->generateEstimate(10, 40, 2); // Moisture: 10-40%

        // Calculate overall health score (0-100)
        $healthScore = $this->calculateHealthScore($nitrogen, $phosphorus, $potassium, $moisture);

        // Generate confidence level (70-95%)
        $confidence = $this->generateEstimate(70, 95, 2);

        // Generate professional message
        $message = $this->generateMessage($healthScore, $nitrogen, $phosphorus, $potassium, $moisture);

        // Generate recommendations
        $recommendations = $this->generateRecommendations($nitrogen, $phosphorus, $potassium, $moisture);

        return [
            'nitrogen_estimate' => $nitrogen,
            'phosphorus_estimate' => $phosphorus,
            'potassium_estimate' => $potassium,
            'moisture_estimate' => $moisture,
            'health_score' => $healthScore,
            'confidence_level' => $confidence,
            'message' => $message,
            'recommendations' => $recommendations,
            'analysis_result' => [
                'timestamp' => now()->toIso8601String(),
                'location' => $latitude && $longitude ? [
                    'latitude' => $latitude,
                    'longitude' => $longitude
                ] : null,
                'model_version' => 'mock-v1.0',
                'note' => 'This is an AI estimation, not laboratory analysis'
            ]
        ];
    }

    /**
     * Generate random estimate within range
     */
    private function generateEstimate(float $min, float $max, int $decimals = 2): float
    {
        $value = $min + mt_rand() / mt_getrandmax() * ($max - $min);
        return round($value, $decimals);
    }

    /**
     * Calculate overall health score based on NPK and moisture
     */
    private function calculateHealthScore(float $n, float $p, float $k, float $moisture): int
    {
        // Ideal ranges (simplified)
        $nScore = $this->scoreParameter($n, 40, 70);
        $pScore = $this->scoreParameter($p, 25, 45);
        $kScore = $this->scoreParameter($k, 100, 180);
        $mScore = $this->scoreParameter($moisture, 20, 35);

        $avgScore = ($nScore + $pScore + $kScore + $mScore) / 4;

        return (int) round($avgScore);
    }

    /**
     * Score individual parameter (0-100)
     */
    private function scoreParameter(float $value, float $idealMin, float $idealMax): int
    {
        if ($value >= $idealMin && $value <= $idealMax) {
            return 100;
        } elseif ($value < $idealMin) {
            $ratio = $value / $idealMin;
            return (int) max(0, $ratio * 100);
        } else {
            $ratio = $idealMax / $value;
            return (int) max(0, $ratio * 100);
        }
    }

    /**
     * Generate professional message based on health score
     */
    private function generateMessage(int $healthScore, float $n, float $p, float $k, float $moisture): string
    {
        if ($healthScore >= 80) {
            return "High fertility potential - Soil conditions are excellent for most crops";
        } elseif ($healthScore >= 60) {
            return "Good soil health - Suitable for selected crops with minor improvements recommended";
        } elseif ($healthScore >= 40) {
            return "Moderate soil health - Improvements recommended for optimal crop productivity";
        } else {
            return "Low soil health - Significant improvements needed before planting";
        }
    }

    /**
     * Generate recommendations based on analysis
     */
    private function generateRecommendations(float $n, float $p, float $k, float $moisture): string
    {
        $recommendations = [];

        // Nitrogen recommendations
        if ($n < 40) {
            $recommendations[] = "Apply nitrogen-rich fertilizers (e.g., urea, ammonium nitrate)";
        } elseif ($n > 70) {
            $recommendations[] = "Nitrogen levels are high - reduce nitrogen fertilizer application";
        }

        // Phosphorus recommendations
        if ($p < 25) {
            $recommendations[] = "Apply phosphorus fertilizers (e.g., superphosphate, DAP)";
        } elseif ($p > 45) {
            $recommendations[] = "Phosphorus levels are adequate - maintain current practices";
        }

        // Potassium recommendations
        if ($k < 100) {
            $recommendations[] = "Apply potassium fertilizers (e.g., muriate of potash, sulfate of potash)";
        } elseif ($k > 180) {
            $recommendations[] = "Potassium levels are high - monitor for nutrient imbalances";
        }

        // Moisture recommendations
        if ($moisture < 20) {
            $recommendations[] = "Soil moisture is low - increase irrigation frequency";
        } elseif ($moisture > 35) {
            $recommendations[] = "Soil moisture is high - ensure proper drainage to prevent waterlogging";
        }

        if (empty($recommendations)) {
            $recommendations[] = "Soil parameters are within acceptable ranges - maintain current management practices";
        }

        $recommendations[] = "Note: These are AI-based estimates. For precise analysis, consider laboratory testing.";

        return implode("\n", $recommendations);
    }
}
