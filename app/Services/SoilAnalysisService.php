<?php

namespace App\Services;

use Anthropic\Client;
use Illuminate\Support\Facades\Log;

class SoilAnalysisService
{
    /**
     * Analyze up to 3 soil photos and return estimated parameters.
     *
     * When ANTHROPIC_API_KEY is configured, this sends the photos to Claude's
     * vision API: it first checks whether they actually show soil, then
     * (only if they do) estimates NPK, moisture, and overall health from what
     * is visible, weighing all angles together. Without a key configured, or
     * if the API call fails for any reason, this falls back to a mock
     * estimate so the rest of the app keeps working — the fallback is
     * flagged in analysis_result so it's never confused with a real reading.
     *
     * @param array $imagePaths Absolute filesystem paths to the stored images (1-3).
     * @param float|null $latitude
     * @param float|null $longitude
     * @return array
     */
    public function analyzeSoil(array $imagePaths, ?float $latitude = null, ?float $longitude = null): array
    {
        $apiKey = config('services.anthropic.key');

        if (empty($apiKey)) {
            Log::warning('SoilAnalysisService: ANTHROPIC_API_KEY is not configured; using mock analysis.');

            return $this->mockAnalysis($latitude, $longitude);
        }

        try {
            return $this->aiAnalysis($apiKey, $imagePaths, $latitude, $longitude);
        } catch (\Throwable $e) {
            Log::error('SoilAnalysisService: AI analysis failed, falling back to mock estimate.', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            return $this->mockAnalysis($latitude, $longitude);
        }
    }

    /**
     * Call Claude's vision API to analyze the actual image content.
     */
    private function aiAnalysis(string $apiKey, array $imagePaths, ?float $latitude, ?float $longitude): array
    {
        $client = new Client(apiKey: $apiKey);

        $imageBlocks = array_map(fn (string $path) => [
            'type' => 'image',
            'source' => [
                'type' => 'base64',
                'mediaType' => $this->detectMediaType($path),
                'data' => base64_encode(file_get_contents($path)),
            ],
        ], $imagePaths);

        $schema = [
            'type' => 'object',
            'properties' => [
                'is_soil_image' => [
                    'type' => 'boolean',
                    'description' => 'True only if the photo clearly shows soil, dirt, or bare ground suitable for soil analysis.',
                ],
                'detected_content' => [
                    'type' => 'string',
                    'description' => 'Brief, concrete description of what the image actually shows, e.g. "reddish-brown loamy soil with some plant debris" or "a dog lying on a carpet".',
                ],
                'soil_type' => [
                    'type' => 'string',
                    'description' => 'Apparent soil type if visible, e.g. Sandy, Clay, Loamy, Silty, Peaty, Chalky. Empty string if not a soil image.',
                ],
                'nitrogen_estimate' => ['type' => 'number', 'description' => 'Estimated nitrogen level in mg/kg, realistically in the 0-100 range. 0 if not a soil image.'],
                'phosphorus_estimate' => ['type' => 'number', 'description' => 'Estimated phosphorus level in mg/kg, realistically in the 0-60 range. 0 if not a soil image.'],
                'potassium_estimate' => ['type' => 'number', 'description' => 'Estimated potassium level in mg/kg, realistically in the 0-220 range. 0 if not a soil image.'],
                'moisture_estimate' => ['type' => 'number', 'description' => 'Estimated soil moisture as a percentage, 0-50. 0 if not a soil image.'],
                'health_score' => ['type' => 'integer', 'description' => 'Overall soil health score from 0 to 100. 0 if not a soil image.'],
                'confidence_level' => ['type' => 'number', 'description' => 'Confidence in this visual estimate, 0-100. Photo-based estimates are inherently limited, so keep this realistic (typically 40-75) rather than overconfident. 0 if not a soil image.'],
                'message' => ['type' => 'string', 'description' => 'One or two sentence professional summary of the finding.'],
                'recommendations' => ['type' => 'string', 'description' => 'Newline-separated, actionable recommendations. If not a soil image, explain that instead and ask the user to upload a soil photo.'],
            ],
            'required' => [
                'is_soil_image', 'detected_content', 'soil_type',
                'nitrogen_estimate', 'phosphorus_estimate', 'potassium_estimate', 'moisture_estimate',
                'health_score', 'confidence_level', 'message', 'recommendations',
            ],
            'additionalProperties' => false,
        ];

        $locationNote = ($latitude && $longitude)
            ? "The photo is geotagged at latitude {$latitude}, longitude {$longitude} — you may factor general regional soil expectations into your estimate if relevant."
            : 'No location data is available for this photo.';

        $photoCount = count($imagePaths);
        $photoCountLabel = $photoCount <= 1 ? 'one photo' : "{$photoCount} photos, taken from different angles";
        $multiPhotoInstruction = $photoCount > 1
            ? ' Weigh all photos together for a more reliable assessment than a single image would give.'
            : '';

        $prompt = <<<PROMPT
        You are an agronomy assistant reviewing {$photoCountLabel} of the same soil sample, submitted through a
        soil-scanning app.{$multiPhotoInstruction}

        First, determine whether these images actually show soil, dirt, or bare ground. If they do NOT
        (e.g. it's a person, an animal, a plant's leaves, an indoor scene, or an unrelated or blurry
        photo), set is_soil_image to false, describe what you actually see in detected_content, set every
        numeric field to 0, and use message/recommendations to explain that no soil analysis was possible
        and ask for a clear soil photo instead.

        If they ARE soil images, visually assess color, texture, apparent moisture, and any visible
        organic matter or debris to produce realistic NPK and moisture estimates, an overall health score,
        and a confidence level that honestly reflects the limits of estimating soil chemistry from a photo
        alone (do not claim lab-grade certainty). Then give a short professional message and concrete,
        actionable recommendations.

        {$locationNote}
        PROMPT;

        $message = $client->messages->create(
            model: 'claude-opus-5',
            maxTokens: 2048,
            outputConfig: [
                'format' => ['type' => 'json_schema', 'schema' => $schema],
                'effort' => 'low',
            ],
            messages: [
                [
                    'role' => 'user',
                    'content' => [
                        ...$imageBlocks,
                        ['type' => 'text', 'text' => $prompt],
                    ],
                ],
            ],
        );

        $result = null;
        foreach ($message->content as $block) {
            if ($block->type === 'text') {
                $result = json_decode($block->text, true);
                break;
            }
        }

        if (!is_array($result)) {
            throw new \RuntimeException('SoilAnalysisService: could not parse a structured response from Claude.');
        }

        return [
            'is_soil_image' => (bool) $result['is_soil_image'],
            'detected_content' => $result['detected_content'] ?? '',
            'soil_type' => $result['soil_type'] !== '' ? ($result['soil_type'] ?? null) : null,
            'nitrogen_estimate' => round((float) $result['nitrogen_estimate'], 2),
            'phosphorus_estimate' => round((float) $result['phosphorus_estimate'], 2),
            'potassium_estimate' => round((float) $result['potassium_estimate'], 2),
            'moisture_estimate' => round((float) $result['moisture_estimate'], 2),
            'health_score' => (int) round($result['health_score']),
            'confidence_level' => round((float) $result['confidence_level'], 2),
            'message' => $result['message'] ?? '',
            'recommendations' => $result['recommendations'] ?? '',
            'analysis_result' => [
                'timestamp' => now()->toIso8601String(),
                'location' => $latitude && $longitude ? ['latitude' => $latitude, 'longitude' => $longitude] : null,
                'model_version' => 'claude-opus-5-vision',
                'message' => $result['message'] ?? '',
                'detected_content' => $result['detected_content'] ?? '',
                'note' => 'AI vision estimate from a single photo, not laboratory analysis.',
            ],
        ];
    }

    /**
     * Guess the Claude-supported media type from the file extension.
     */
    private function detectMediaType(string $imagePath): string
    {
        return match (strtolower(pathinfo($imagePath, PATHINFO_EXTENSION))) {
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };
    }

    /**
     * Fallback mock analysis used when no API key is configured, or the AI
     * call fails. Generates plausible random values rather than a real
     * image-based estimate — never used to reject an upload, since we can't
     * actually see what's in the photo this way.
     */
    private function mockAnalysis(?float $latitude, ?float $longitude): array
    {
        $nitrogen = $this->generateEstimate(20, 80, 2);
        $phosphorus = $this->generateEstimate(10, 50, 2);
        $potassium = $this->generateEstimate(50, 200, 2);
        $moisture = $this->generateEstimate(10, 40, 2);

        $healthScore = $this->calculateHealthScore($nitrogen, $phosphorus, $potassium, $moisture);
        $confidence = $this->generateEstimate(70, 95, 2);
        $message = $this->generateMessage($healthScore);
        $recommendations = $this->generateRecommendations($nitrogen, $phosphorus, $potassium, $moisture);

        return [
            'is_soil_image' => true,
            'detected_content' => '',
            'soil_type' => null,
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
                'location' => $latitude && $longitude ? ['latitude' => $latitude, 'longitude' => $longitude] : null,
                'model_version' => 'mock-v1.0',
                'message' => $message,
                'note' => 'AI analysis unavailable (no ANTHROPIC_API_KEY configured, or the request failed) — this is a placeholder estimate, not derived from the image.',
            ],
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
        $nScore = $this->scoreParameter($n, 40, 70);
        $pScore = $this->scoreParameter($p, 25, 45);
        $kScore = $this->scoreParameter($k, 100, 180);
        $mScore = $this->scoreParameter($moisture, 20, 35);

        return (int) round(($nScore + $pScore + $kScore + $mScore) / 4);
    }

    /**
     * Score individual parameter (0-100)
     */
    private function scoreParameter(float $value, float $idealMin, float $idealMax): int
    {
        if ($value >= $idealMin && $value <= $idealMax) {
            return 100;
        } elseif ($value < $idealMin) {
            return (int) max(0, ($value / $idealMin) * 100);
        }

        return (int) max(0, ($idealMax / $value) * 100);
    }

    /**
     * Generate professional message based on health score
     */
    private function generateMessage(int $healthScore): string
    {
        if ($healthScore >= 80) {
            return 'High fertility potential - Soil conditions are excellent for most crops';
        } elseif ($healthScore >= 60) {
            return 'Good soil health - Suitable for selected crops with minor improvements recommended';
        } elseif ($healthScore >= 40) {
            return 'Moderate soil health - Improvements recommended for optimal crop productivity';
        }

        return 'Low soil health - Significant improvements needed before planting';
    }

    /**
     * Generate recommendations based on analysis
     */
    private function generateRecommendations(float $n, float $p, float $k, float $moisture): string
    {
        $recommendations = [];

        if ($n < 40) {
            $recommendations[] = 'Apply nitrogen-rich fertilizers (e.g., urea, ammonium nitrate)';
        } elseif ($n > 70) {
            $recommendations[] = 'Nitrogen levels are high - reduce nitrogen fertilizer application';
        }

        if ($p < 25) {
            $recommendations[] = 'Apply phosphorus fertilizers (e.g., superphosphate, DAP)';
        } elseif ($p > 45) {
            $recommendations[] = 'Phosphorus levels are adequate - maintain current practices';
        }

        if ($k < 100) {
            $recommendations[] = 'Apply potassium fertilizers (e.g., muriate of potash, sulfate of potash)';
        } elseif ($k > 180) {
            $recommendations[] = 'Potassium levels are high - monitor for nutrient imbalances';
        }

        if ($moisture < 20) {
            $recommendations[] = 'Soil moisture is low - increase irrigation frequency';
        } elseif ($moisture > 35) {
            $recommendations[] = 'Soil moisture is high - ensure proper drainage to prevent waterlogging';
        }

        if (empty($recommendations)) {
            $recommendations[] = 'Soil parameters are within acceptable ranges - maintain current management practices';
        }

        $recommendations[] = 'Note: These are AI-based estimates. For precise analysis, consider laboratory testing.';

        return implode("\n", $recommendations);
    }
}
