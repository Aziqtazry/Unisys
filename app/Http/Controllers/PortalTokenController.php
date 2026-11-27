<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PortalTokenController extends Controller
{
    /**
     * Issue a single-use cross-portal token for the current user.
     * The portal picker calls this when a user clicks a portal card.
     */
    public function issue(Request $request)
    {
        $request->validate(['portal' => 'required|in:hrms,hepa,admin']);

        $user = $request->user();
        $portal = $request->input('portal');

        $employee = $user->employee;
        $allowed = match ($portal) {
            'hrms' => true,
            'hepa' => (bool) $employee?->can_access_hepa,
            'admin' => (bool) $employee?->can_access_admin,
        };

        abort_unless($allowed, 403, "No access to {$portal} portal.");

        if (config('app.vercel_demo')) {
            return response()->json(['url' => $this->destination($portal)]);
        }

        $token = Str::random(64);
        Cache::put("portal-token:{$token}", [
            'user_id' => $user->id,
            'portal' => $portal,
        ], now()->addSeconds(60));

        return response()->json([
            'url' => route('portal.token.consume', ['token' => $token]),
        ]);
    }

    /**
     * Consume a single-use token and enter the target portal.
     */
    public function consume(string $token)
    {
        $payload = Cache::pull("portal-token:{$token}"); // pull = read + delete (single use)

        abort_unless($payload, 403, 'Invalid or expired portal token.');

        Auth::loginUsingId($payload['user_id']);

        return redirect($this->destination($payload['portal']));
    }

    private function destination(string $portal): string
    {
        return match ($portal) {
            'hrms' => route('hrms.dashboard'),
            'hepa' => route('eacademic.hepa.dashboard'),
            'admin' => route('eacademic.admin.home'),
        };
    }
}
