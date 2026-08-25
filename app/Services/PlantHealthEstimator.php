<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PlantHealthEstimator
{
    /**
     * Run the full analysis pipeline: try the Groq vision model first, and
     * fall back to the offline keyword heuristic if it's unreachable, not
     * configured, rate-limited, or returns something we can't trust. This
     * method never throws — a scan should never hard-fail because a third
     * party API had a bad moment.
     */
    public function analyzeImages(
        array $imagePaths,
        ?string $plantType,
        ?string $growthStage = null,
        ?string $symptoms = null
    ): array {
        $apiKey = config('services.groq.api_key');

        if (blank($apiKey)) {
            return $this->fallbackHeuristic($plantType, $symptoms, $growthStage, 'no_api_key_configured');
        }

        try {
            $result = $this->callGroqVision($imagePaths, $plantType, $growthStage, $symptoms, $apiKey);
        } catch (\Throwable $e) {
            Log::warning('Groq vision call failed, using heuristic fallback.', [
                'error' => $e->getMessage(),
            ]);

            return $this->fallbackHeuristic($plantType, $symptoms, $growthStage, 'exception: ' . $e->getMessage());
        }

        return $result ?? $this->fallbackHeuristic($plantType, $symptoms, $growthStage, 'unusable_response');
    }

    /**
     * @return array|null null means "no usable result", caller falls back.
     */
    private function callGroqVision(
        array $imagePaths,
        ?string $plantType,
        ?string $growthStage,
        ?string $symptoms,
        string $apiKey
    ): ?array {
        $imageBlocks = array_map(function (string $path) {
            $data = base64_encode(file_get_contents($path));
            $mimeType = mime_content_type($path) ?: 'image/jpeg';

            return ['type' => 'image_url', 'image_url' => ['url' => "data:{$mimeType};base64,{$data}"]];
        }, $imagePaths);

        $content = array_merge(
            [['type' => 'text', 'text' => $this->buildPrompt($plantType, $growthStage, $symptoms, count($imagePaths))]],
            $imageBlocks
        );

        $response = Http::withToken($apiKey)
            ->timeout(15)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => config('services.groq.model'),
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $content,
                    ],
                ],
                'temperature' => 0.4,
                // Qwen 3.6 27B is a "thinking" model by default — without this it
                // wraps the JSON answer in a multi-paragraph <think>...</think>
                // block, which both breaks naive JSON parsing and adds several
                // seconds of pure reasoning latency for what is a simple
                // classification task. 'hidden' returns only the final answer.
                'reasoning_format' => 'hidden',
                'reasoning_effort' => 'none',
            ]);

        if (! $response->successful()) {
            Log::warning('Groq vision request returned a non-2xx response.', [
                'status' => $response->status(),
                'body' => Str::limit($response->body(), 500),
            ]);

            return null;
        }

        $parsed = $this->decodeJsonResponse($response->json('choices.0.message.content'));

        if (! $parsed || ! isset($parsed['condition'])) {
            Log::warning('Groq vision response was not the expected JSON shape.', [
                'raw' => Str::limit((string) $response->json('choices.0.message.content'), 500),
            ]);

            return null;
        }

        $identifiedPlant = trim((string) ($parsed['identified_plant'] ?? ''));

        return [
            'detected_issue' => (string) $parsed['condition'],
            'confidence_percentage' => max(0, min(100, (int) ($parsed['confidence'] ?? 0))),
            'severity_level' => $this->normalizeSeverity($parsed['severity'] ?? null),
            'likely_cause' => $parsed['reasoning'] ?? null,
            'recommendations' => $parsed['recommendation'] ?? 'No specific recommendation was returned.',
            'identified_plant' => $identifiedPlant !== '' ? $identifiedPlant : null,
            'identification_confidence' => isset($parsed['identification_confidence'])
                ? max(0, min(100, (int) $parsed['identification_confidence']))
                : null,
            'source' => 'ai_vision',
            'analysis_result' => [
                'timestamp' => now()->toIso8601String(),
                'plant_type' => $plantType,
                'growth_stage' => $growthStage,
                'source' => 'ai_vision',
                'model' => config('services.groq.model'),
                'note' => 'AI-assisted visual estimate from a general-purpose multimodal model reasoning over the photo — not a specialized model trained on a labeled plant-disease dataset. Verify anything critical.',
            ],
        ];
    }

    /**
     * The model occasionally wraps its answer in a <think>...</think>
     * reasoning block (belt-and-suspenders in case 'reasoning_format':
     * 'hidden' isn't honored) and/or a markdown code fence, despite being
     * told to respond with only JSON — strip both before decoding rather
     * than trusting the instruction to always hold.
     */
    private function decodeJsonResponse(?string $raw): ?array
    {
        if (! $raw) {
            return null;
        }

        $raw = preg_replace('/<think>.*?<\/think>/is', '', $raw);
        $raw = trim($raw);
        $raw = preg_replace('/^```(?:json)?/i', '', $raw);
        $raw = preg_replace('/```$/', '', $raw);
        $decoded = json_decode(trim($raw), true);

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * The prompt asks for human-readable severity words; normalize them to
     * the app's actual enum (plant_scans.severity_level: low/medium/high)
     * so the AI path and the heuristic path store the same vocabulary.
     */
    private function normalizeSeverity(?string $severity): ?string
    {
        if (! $severity) {
            return null;
        }

        return match (strtolower($severity)) {
            'mild', 'low' => 'low',
            'moderate', 'medium' => 'medium',
            'severe', 'high' => 'high',
            default => null,
        };
    }

    private function buildPrompt(?string $plantType, ?string $growthStage, ?string $symptoms, int $photoCount = 1): string
    {
        $stageContext = $growthStage ? "The plant is at the {$growthStage} growth stage." : '';

        return <<<PROMPT
        You are assisting a plant health scanning tool. You are shown {$this->photoCountLabel($photoCount)} of the same plant. {$this->multiPhotoInstruction($photoCount)}

        {$this->plantTypeContext($plantType)}
        {$stageContext}
        {$this->symptomsContext($symptoms)}

        Respond with ONLY valid JSON, no other text, in exactly this shape:
        {
          "identified_plant": "<common name of the plant/fruit/flower species you see, e.g. 'Tomato', 'Rose', 'Mango'>",
          "identification_confidence": <integer 0-100>,
          "condition": "<short name, e.g. 'Early blight', 'Nitrogen deficiency', or 'Healthy'>",
          "confidence": <integer 0-100>,
          "severity": "<Mild|Moderate|Severe|null if Healthy>",
          "reasoning": "<one sentence on what visual signs led to this>",
          "recommendation": "<one or two specific, actionable sentences>"
        }
        PROMPT;
    }

    private function photoCountLabel(int $count): string
    {
        return $count <= 1 ? 'one photo' : "{$count} photos, taken from different angles";
    }

    private function multiPhotoInstruction(int $count): string
    {
        return $count > 1
            ? 'Weigh all photos together for a more reliable assessment than a single image would give.'
            : '';
    }

    private function plantTypeContext(?string $plantType): string
    {
        return $plantType
            ? "The user labeled this as a \"{$plantType}\". Still identify the species independently from the image — if what you see doesn't match, say so in \"identified_plant\" rather than just echoing back what the user typed."
            : 'The user did not specify the plant type — identify the species from the image yourself.';
    }

    private function symptomsContext(?string $symptoms): string
    {
        return $symptoms
            ? "The user additionally reports these symptoms: \"{$symptoms}\". Weigh this alongside what you see in the image."
            : 'No symptoms were reported by the user — rely on the image alone.';
    }

    /* -----------------------------------------------------------------
     * Keyword heuristic — the fallback path. No network call and no
     * image reading, just the reported symptoms matched against a
     * per-crop condition table, so a scan never dead-ends on an error
     * page just because the vision API had a bad moment.
     * ------------------------------------------------------------- */

    private function fallbackHeuristic(?string $plantType, ?string $symptoms, ?string $growthStage, string $reason): array
    {
        $match = $this->matchKeywords($plantType, $symptoms);

        return [
            'detected_issue' => $match['condition'],
            'confidence_percentage' => $match['confidence'],
            'severity_level' => $match['severity'],
            'likely_cause' => $match['cause'],
            'recommendations' => $match['recommendation'],
            // The heuristic never looks at the photo, so it has no honest
            // basis for identifying the species — leave it null rather than
            // just echoing back whatever the user typed as if it were confirmed.
            'identified_plant' => null,
            'identification_confidence' => null,
            'source' => 'heuristic_fallback',
            'analysis_result' => [
                'timestamp' => now()->toIso8601String(),
                'plant_type' => $plantType,
                'growth_stage' => $growthStage,
                'source' => 'heuristic_fallback',
                'fallback_reason' => $reason,
                'note' => 'The AI vision model was unavailable, so this result came from keyword matching against the reported symptoms instead of the photo.',
            ],
        ];
    }

    private function matchKeywords(?string $plantType, ?string $symptoms): array
    {
        $text = strtolower((string) $symptoms);

        if ($text !== '') {
            foreach ($this->conditionTable($plantType) as $condition) {
                foreach ($condition['keywords'] as $keyword) {
                    if (str_contains($text, $keyword)) {
                        return $condition;
                    }
                }
            }

            // Symptoms were given but matched nothing recognized — say so
            // honestly instead of guessing a disease at random.
            return [
                'condition' => 'Inconclusive',
                'confidence' => 35,
                'severity' => null,
                'cause' => 'The reported symptoms did not match any condition in the offline keyword table.',
                'recommendation' => 'Re-scan when the AI vision service is reachable, or describe the symptoms in more detail (leaf color, spots, wilting, pests).',
            ];
        }

        return [
            'condition' => 'Inconclusive',
            'confidence' => 30,
            'severity' => null,
            'cause' => 'No symptoms were described and the vision model was unavailable, so no image-based signal could be used.',
            'recommendation' => 'Re-scan when the AI vision service is reachable, or describe any visible symptoms when submitting.',
        ];
    }

    /**
     * Per-crop keyword -> condition table. Crop-specific entries are
     * checked first (more precise), then the common list.
     */
    private function conditionTable(?string $plantType): array
    {
        $cropSpecific = [
            'maize' => [
                [
                    'condition' => 'Maize leaf blight',
                    'keywords' => ['blight', 'streak', 'lesion'],
                    'confidence' => 55,
                    'severity' => 'medium',
                    'cause' => 'Fungal disease common in warm, humid conditions.',
                    'recommendation' => 'Remove affected leaves, improve airflow between plants, and apply a fungicide labeled for maize leaf blight.',
                ],
                [
                    'condition' => 'Fall armyworm damage',
                    'keywords' => ['armyworm', 'worm', 'caterpillar', 'holes', 'chewed'],
                    'confidence' => 55,
                    'severity' => 'high',
                    'cause' => 'The reported feeding pattern is consistent with fall armyworm activity.',
                    'recommendation' => 'Inspect the whorl for larvae and apply a targeted insecticide or biological control early, before the infestation spreads.',
                ],
            ],
            'tomato' => [
                [
                    'condition' => 'Early blight',
                    'keywords' => ['spot', 'spots', 'brown spot', 'lesion', 'blight'],
                    'confidence' => 55,
                    'severity' => 'medium',
                    'cause' => 'Dark, target-like spots on lower leaves are the classic sign of early blight.',
                    'recommendation' => 'Remove and destroy affected foliage, avoid overhead watering, and apply a fungicide labeled for early blight.',
                ],
                [
                    'condition' => 'Tomato mosaic virus',
                    'keywords' => ['mosaic', 'mottle', 'mottled', 'streak'],
                    'confidence' => 50,
                    'severity' => 'medium',
                    'cause' => 'Mottled, uneven leaf coloring is characteristic of a viral mosaic infection.',
                    'recommendation' => 'Remove and destroy infected plants — there is no cure — and disinfect tools between plants to limit spread.',
                ],
            ],
            'cassava' => [
                [
                    'condition' => 'Cassava mosaic disease',
                    'keywords' => ['mosaic', 'mottle', 'mottled', 'yellow pattern'],
                    'confidence' => 55,
                    'severity' => 'medium',
                    'cause' => 'Mottled yellow-green leaf patterning matches cassava mosaic disease, spread by whiteflies.',
                    'recommendation' => 'Uproot and destroy severely affected plants, and plant certified disease-free cuttings next season.',
                ],
                [
                    'condition' => 'Cassava brown streak disease',
                    'keywords' => ['brown streak', 'streak', 'root rot'],
                    'confidence' => 50,
                    'severity' => 'high',
                    'cause' => 'Brown streaking on stems or roots is characteristic of cassava brown streak disease.',
                    'recommendation' => 'Avoid replanting cuttings from affected plants and consult an extension officer — this disease can devastate the root harvest unseen.',
                ],
            ],
        ];

        $common = [
            [
                'condition' => 'Powdery mildew',
                'keywords' => ['powdery', 'mildew', 'white powder', 'white patches', 'white spots'],
                'confidence' => 50,
                'severity' => 'medium',
                'cause' => 'A white, powdery coating on leaves is a textbook sign of powdery mildew.',
                'recommendation' => 'Improve air circulation, avoid wetting foliage when watering, and apply a sulfur or potassium-bicarbonate fungicide.',
            ],
            [
                'condition' => 'Nitrogen deficiency',
                'keywords' => ['yellow', 'yellowing', 'pale', 'chlorosis', 'pale green'],
                'confidence' => 45,
                'severity' => 'low',
                'cause' => 'Uniform yellowing, especially of older leaves, typically points to nitrogen deficiency.',
                'recommendation' => 'Apply a nitrogen-rich fertilizer (e.g. urea or ammonium nitrate) and confirm with a soil test if possible.',
            ],
            [
                'condition' => 'Phosphorus deficiency',
                'keywords' => ['purple', 'purplish', 'reddish leaf', 'stunt', 'stunted'],
                'confidence' => 45,
                'severity' => 'low',
                'cause' => 'Purplish discoloration and stunted growth are common signs of phosphorus deficiency.',
                'recommendation' => 'Apply a phosphorus fertilizer (e.g. superphosphate or DAP) and check soil pH, which affects phosphorus uptake.',
            ],
            [
                'condition' => 'Pest infestation',
                'keywords' => ['pest', 'insect', 'bug', 'aphid', 'caterpillar', 'worm', 'holes', 'chewed', 'chew'],
                'confidence' => 50,
                'severity' => 'medium',
                'cause' => 'Reported feeding damage is consistent with insect pest activity.',
                'recommendation' => 'Identify the specific pest where possible and apply a targeted insecticide or biological control.',
            ],
            [
                'condition' => 'Water stress',
                'keywords' => ['wilt', 'wilting', 'droop', 'drooping', 'curl', 'curling', 'dry', 'dried'],
                'confidence' => 45,
                'severity' => 'low',
                'cause' => 'Wilting or leaf curling usually reflects insufficient (or occasionally excessive) water.',
                'recommendation' => 'Check soil moisture and drainage, and adjust the watering schedule accordingly.',
            ],
            [
                'condition' => 'Healthy',
                'keywords' => ['healthy', 'no problem', 'looks fine', 'looks good', 'no issue'],
                'confidence' => 60,
                'severity' => null,
                'cause' => 'No concerning symptoms were reported.',
                'recommendation' => 'Continue current care practices and monitor regularly for changes.',
            ],
        ];

        $key = strtolower((string) $plantType);

        return array_merge($cropSpecific[$key] ?? [], $common);
    }
}
