<?php

namespace App\Services;

class PlantAnalysisService
{
    /**
     * Analyze plant image for diseases and health issues
     * This is a mock implementation that will be replaced with actual AI model
     *
     * @param string $imagePath
     * @param string $plantType
     * @param string|null $growthStage
     * @param float|null $latitude
     * @param float|null $longitude
     * @return array
     */
    public function analyzePlant(
        string $imagePath,
        string $plantType,
        ?string $growthStage = null,
        ?float $latitude = null,
        ?float $longitude = null
    ): array {
        // Mock AI analysis - generates realistic scenarios
        // In production, this would call an actual ML model

        $scenarios = $this->getPlantScenarios($plantType);
        $selectedScenario = $scenarios[array_rand($scenarios)];

        // Generate confidence (60-95%)
        $confidence = $this->generateEstimate(60, 95, 2);

        // Determine severity based on confidence and issue type
        $severity = $this->determineSeverity($selectedScenario['type'], $confidence);

        return [
            'detected_issue' => $selectedScenario['issue'],
            'confidence_percentage' => $confidence,
            'severity_level' => $severity,
            'likely_cause' => $selectedScenario['cause'],
            'recommendations' => $this->generateRecommendations($selectedScenario, $plantType, $severity),
            'analysis_result' => [
                'timestamp' => now()->toIso8601String(),
                'plant_type' => $plantType,
                'growth_stage' => $growthStage,
                'location' => $latitude && $longitude ? [
                    'latitude' => $latitude,
                    'longitude' => $longitude
                ] : null,
                'model_version' => 'mock-v1.0',
                'note' => 'This is an AI estimation with ' . round($confidence, 0) . '% confidence. For critical cases, consult an agricultural expert.'
            ]
        ];
    }

    /**
     * Get possible scenarios for different plant types
     */
    private function getPlantScenarios(string $plantType): array
    {
        $commonScenarios = [
            [
                'type' => 'healthy',
                'issue' => 'Healthy Plant',
                'cause' => 'No significant issues detected. Plant appears to be in good condition.'
            ],
            [
                'type' => 'disease',
                'issue' => 'Fungal Infection',
                'cause' => 'Possible fungal disease due to high humidity and poor air circulation'
            ],
            [
                'type' => 'deficiency',
                'issue' => 'Nitrogen Deficiency',
                'cause' => 'Yellowing leaves indicate possible nitrogen deficiency in soil'
            ],
            [
                'type' => 'deficiency',
                'issue' => 'Phosphorus Deficiency',
                'cause' => 'Purple discoloration suggests phosphorus deficiency'
            ],
            [
                'type' => 'pest',
                'issue' => 'Pest Damage',
                'cause' => 'Leaf damage patterns consistent with insect feeding activity'
            ],
            [
                'type' => 'stress',
                'issue' => 'Water Stress',
                'cause' => 'Wilting and leaf curling indicate insufficient water supply'
            ],
        ];

        // Plant-specific scenarios
        $specificScenarios = [
            'maize' => [
                [
                    'type' => 'disease',
                    'issue' => 'Maize Leaf Blight',
                    'cause' => 'Fungal disease common in warm, humid conditions'
                ],
                [
                    'type' => 'pest',
                    'issue' => 'Fall Armyworm Damage',
                    'cause' => 'Pest infestation affecting leaf and stem tissue'
                ],
            ],
            'tomato' => [
                [
                    'type' => 'disease',
                    'issue' => 'Early Blight',
                    'cause' => 'Fungal disease causing dark spots on leaves'
                ],
                [
                    'type' => 'disease',
                    'issue' => 'Tomato Mosaic Virus',
                    'cause' => 'Viral infection causing mottled leaf patterns'
                ],
            ],
            'cassava' => [
                [
                    'type' => 'disease',
                    'issue' => 'Cassava Mosaic Disease',
                    'cause' => 'Viral disease transmitted by whiteflies'
                ],
                [
                    'type' => 'disease',
                    'issue' => 'Cassava Brown Streak Disease',
                    'cause' => 'Viral disease affecting roots and stems'
                ],
            ],
        ];

        $plantTypeLower = strtolower($plantType);

        if (isset($specificScenarios[$plantTypeLower])) {
            return array_merge($commonScenarios, $specificScenarios[$plantTypeLower]);
        }

        return $commonScenarios;
    }

    /**
     * Determine severity level based on issue type and confidence
     */
    private function determineSeverity(string $type, float $confidence): string
    {
        if ($type === 'healthy') {
            return 'low';
        }

        if ($confidence >= 80) {
            return ($type === 'disease' || $type === 'pest') ? 'high' : 'medium';
        } elseif ($confidence >= 65) {
            return 'medium';
        } else {
            return 'low';
        }
    }

    /**
     * Generate recommendations based on detected issue
     */
    private function generateRecommendations(array $scenario, string $plantType, string $severity): string
    {
        $recommendations = [];

        switch ($scenario['type']) {
            case 'healthy':
                $recommendations[] = "Continue current care practices";
                $recommendations[] = "Monitor regularly for any changes";
                $recommendations[] = "Maintain proper watering and fertilization schedule";
                break;

            case 'disease':
                $recommendations[] = "Remove and destroy affected plant parts";
                $recommendations[] = "Apply appropriate fungicide or treatment";
                $recommendations[] = "Improve air circulation around plants";
                $recommendations[] = "Avoid overhead watering to reduce humidity";
                if ($severity === 'high') {
                    $recommendations[] = "Consider removing severely infected plants to prevent spread";
                }
                break;

            case 'deficiency':
                $recommendations[] = "Apply appropriate fertilizer to address nutrient deficiency";
                $recommendations[] = "Conduct soil test for precise nutrient levels";
                $recommendations[] = "Adjust fertilization schedule based on plant needs";
                break;

            case 'pest':
                $recommendations[] = "Identify specific pest for targeted treatment";
                $recommendations[] = "Apply appropriate pesticide or use biological control";
                $recommendations[] = "Remove heavily damaged leaves";
                $recommendations[] = "Monitor neighboring plants for infestation";
                break;

            case 'stress':
                $recommendations[] = "Adjust watering schedule to meet plant needs";
                $recommendations[] = "Check soil drainage and moisture retention";
                $recommendations[] = "Provide shade during extreme heat if necessary";
                break;
        }

        $recommendations[] = "\nIMPORTANT: This is an AI-based assessment. For critical plant health issues, consult a certified agricultural extension officer or plant pathologist.";

        return implode("\n", $recommendations);
    }

    /**
     * Generate random estimate within range
     */
    private function generateEstimate(float $min, float $max, int $decimals = 2): float
    {
        $value = $min + mt_rand() / mt_getrandmax() * ($max - $min);
        return round($value, $decimals);
    }
}
