<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckMenuAccess
{
    public function handle(Request $request, Closure $next, ?string $routeName = null): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $currentRoute = $routeName ?: $request->route()?->getName();

        if (!$currentRoute || !DB::table('menus')->where('route_name', $currentRoute)->exists()) {
            return $next($request);
        }

        if (!auth()->user()->hasMenuAccess($currentRoute)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman atau fitur ini.');
        }

        return $next($request);
    }
}