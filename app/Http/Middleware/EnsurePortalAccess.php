<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortalAccess
{
    /**
     * Guard a portal by its employee access flag.
     *
     * Usage: ->middleware('portal:hepa') / 'portal:admin' / 'portal:hrms'
     */
    public function handle(Request $request, Closure $next, string $portal): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $employee = $user->employee;

        $allowed = match ($portal) {
            'hrms' => $user->hasRole(['Superadmin', 'HR Officer', 'Supervisor/HOD', 'Employee']),
            'hepa' => (bool) $employee?->can_access_hepa,
            'admin' => (bool) $employee?->can_access_admin,
            'student' => $user->hasRole('Student'),
            default => false,
        };

        if (! $allowed) {
            return redirect()
                ->route('portal.picker')
                ->with('error', "You don't have access to the {$portal} portal.");
        }

        return $next($request);
    }
}
