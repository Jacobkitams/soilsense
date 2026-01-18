<?php

namespace App\Http\Middleware;

use App\Services\ActivityLogService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    protected $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log for authenticated users
        if (auth()->check()) {
            $this->logRequest($request);
        }

        return $response;
    }

    /**
     * Log the request
     */
    protected function logRequest(Request $request): void
    {
        $method = $request->method();
        $path = $request->path();
        $action = $request->route()?->getActionName() ?? 'Unknown';

        // Skip logging for certain routes
        $skipRoutes = ['_debugbar', 'livewire', 'api'];
        foreach ($skipRoutes as $skip) {
            if (str_contains($path, $skip)) {
                return;
            }
        }

        // Log specific actions
        if ($method === 'POST' || $method === 'PUT' || $method === 'DELETE') {
            $activity = $this->generateActivityMessage($method, $path, $request);

            if ($activity) {
                $this->activityLogService->log($activity);
            }
        }
    }

    /**
     * Generate activity message based on request
     */
    protected function generateActivityMessage(string $method, string $path, Request $request): ?string
    {
        // Customize based on your routes
        if (str_contains($path, 'soil-scans') && $method === 'POST') {
            return 'Created a new soil scan';
        }

        if (str_contains($path, 'plant-scans') && $method === 'POST') {
            return 'Created a new plant scan';
        }

        if (str_contains($path, 'users') && $method === 'POST') {
            return 'Created a new user';
        }

        if (str_contains($path, 'companies') && $method === 'POST') {
            return 'Created a new company';
        }

        if ($method === 'PUT' || $method === 'PATCH') {
            return "Updated " . str_replace('/', ' ', $path);
        }

        if ($method === 'DELETE') {
            return "Deleted " . str_replace('/', ' ', $path);
        }

        return null;
    }
}
