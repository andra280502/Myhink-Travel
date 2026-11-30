<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LegacyAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $hasLegacyAdmin = false;
        if (session_status() === PHP_SESSION_NONE) {
            session_name('PHPSESSID');
            session_start();
            $hasLegacyAdmin = !empty($_SESSION['user_id'])
                && in_array($_SESSION['role'] ?? '', ['admin', 'administrator'], true);
            session_write_close();
        }

        if (!$hasLegacyAdmin) {
            return redirect('/login.php');
        }

        return $next($request);
    }
}
