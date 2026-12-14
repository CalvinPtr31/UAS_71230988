<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class cekPeran
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$peran): Response
    {
        if (!$request->user() || !in_array($request->user()->peran, $peran)) {
            abort(403, 'Akses ditolak.');
        }
        return $next($request);
    }
}
