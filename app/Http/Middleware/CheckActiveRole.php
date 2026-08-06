<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckActiveRole
{
    /**
     * Pastikan session active_role_id telah diset.
     * Jika belum, auto-set ke role pertama yang dimiliki user.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            // Jika belum ada role aktif di session, set secara default
            if (!session('active_role_id')) {
                $firstRole = $user->roles()->orderBy('sort_order')->first();
                if ($firstRole) {
                    session(['active_role_id' => $firstRole->id]);
                }
            }

            // Share data ke semua view
            $accessibleMenus = $user->accessibleMenus();
            $activeRole = $user->activeRole();

            view()->share('accessibleMenus', $accessibleMenus);
            view()->share('activeRole', $activeRole);
            view()->share('userRoles', $user->roles()->orderBy('sort_order')->get());
        }

        return $next($request);
    }
}
