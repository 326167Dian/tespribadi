<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Hanya admin berperan "pemilik" yang boleh melanjutkan. */
class PastikanPemilik
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->pemilik()) {
            if ($request->expectsJson()) {
                abort(403, 'Hanya pemilik yang boleh melakukan ini.');
            }

            return redirect()->route('admin.dashboard')->with('error', 'Menu ini hanya untuk pemilik.');
        }

        return $next($request);
    }
}
