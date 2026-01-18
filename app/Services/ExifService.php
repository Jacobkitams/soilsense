<?php

namespace App\Services;

class ExifService
{
    /**
     * Extract GPS coordinates from image EXIF data
     *
     * @param string $imagePath
     * @return array|null ['latitude' => float, 'longitude' => float]
     */
    public function extractGPS(string $imagePath): ?array
    {
        // Check if file exists
        if (!file_exists($imagePath)) {
            return null;
        }

        // Check if EXIF extension is available
        if (!function_exists('exif_read_data')) {
            return null;
        }

        try {
            $exif = @exif_read_data($imagePath, 0, true);

            if (!$exif || !isset($exif['GPS'])) {
                return null;
            }

            $gps = $exif['GPS'];

            // Check if required GPS data exists
            if (
                !isset($gps['GPSLatitude']) || !isset($gps['GPSLongitude']) ||
                !isset($gps['GPSLatitudeRef']) || !isset($gps['GPSLongitudeRef'])
            ) {
                return null;
            }

            $latitude = $this->convertGPSToDecimal(
                $gps['GPSLatitude'],
                $gps['GPSLatitudeRef']
            );

            $longitude = $this->convertGPSToDecimal(
                $gps['GPSLongitude'],
                $gps['GPSLongitudeRef']
            );

            return [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ];
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Convert GPS coordinates from degrees/minutes/seconds to decimal
     *
     * @param array $coordinate
     * @param string $hemisphere
     * @return float
     */
    private function convertGPSToDecimal(array $coordinate, string $hemisphere): float
    {
        // Convert fractions to float
        $degrees = $this->fractionToFloat($coordinate[0]);
        $minutes = $this->fractionToFloat($coordinate[1]);
        $seconds = $this->fractionToFloat($coordinate[2]);

        // Calculate decimal degrees
        $decimal = $degrees + ($minutes / 60) + ($seconds / 3600);

        // Adjust for hemisphere
        if ($hemisphere === 'S' || $hemisphere === 'W') {
            $decimal *= -1;
        }

        return round($decimal, 7);
    }

    /**
     * Convert fraction string to float
     *
     * @param mixed $fraction
     * @return float
     */
    private function fractionToFloat($fraction): float
    {
        if (is_numeric($fraction)) {
            return (float) $fraction;
        }

        if (is_string($fraction) && strpos($fraction, '/') !== false) {
            $parts = explode('/', $fraction);
            if (count($parts) === 2 && $parts[1] != 0) {
                return (float) $parts[0] / (float) $parts[1];
            }
        }

        return 0.0;
    }

    /**
     * Verify if two GPS coordinates are close to each other
     * Returns true if within approximately 100 meters
     *
     * @param float $lat1
     * @param float $lon1
     * @param float $lat2
     * @param float $lon2
     * @return bool
     */
    public function verifyLocationMatch(float $lat1, float $lon1, float $lat2, float $lon2): bool
    {
        $distance = $this->calculateDistance($lat1, $lon1, $lat2, $lon2);

        // Consider match if within 100 meters
        return $distance <= 0.1; // 0.1 km = 100 meters
    }

    /**
     * Calculate distance between two GPS coordinates in kilometers
     *
     * @param float $lat1
     * @param float $lon1
     * @param float $lat2
     * @param float $lon2
     * @return float Distance in kilometers
     */
    private function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371; // Earth's radius in kilometers

        $latDiff = deg2rad($lat2 - $lat1);
        $lonDiff = deg2rad($lon2 - $lon1);

        $a = sin($latDiff / 2) * sin($latDiff / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($lonDiff / 2) * sin($lonDiff / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
