<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCompanyAccess
{
    /**
     * Handle an incoming request.
     * Ensures users can only access data from their own company
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Ensure user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Super admin has access to all companies
        if ($user->role === 'super_admin') {
            return $next($request);
        }

        // For other users, ensure they have a company assigned
        if (!$user->company_id) {
            abort(403, 'No company assigned to your account.');
        }

        // Get the company_id from the route parameter or request body
        $companyId = $this->getCompanyIdFromRequest($request);

        // If a company ID is present in the request, verify it matches the user's company
        if ($companyId && $companyId != $user->company_id) {
            abort(403, 'You do not have access to this company\'s data.');
        }

        // Store user's company_id in request for easy access in controllers
        $request->merge(['user_company_id' => $user->company_id]);

        return $next($request);
    }

    /**
     * Attempts to extract a company ID from the request.
     * Checks route parameters (e.g., /companies/{company}) and request body/query parameters.
     *
     * @param Request $request
     * @return int|string|null
     */
    private function getCompanyIdFromRequest(Request $request)
    {
        // Check route parameters for a 'company' model or ID
        if ($request->route('company')) {
            $company = $request->route('company');
            return is_object($company) ? $company->id : $company;
        }

        // Check for 'company_id' in the request body or query parameters
        if ($request->has('company_id')) {
            return $request->input('company_id');
        }

        return null;
    }
}
