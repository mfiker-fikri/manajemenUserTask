<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\Log;

class LogRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Log::channel('api_activity')->info($request->method() . ' ' . $request->path(), [
            'user' => auth()->user()->id ?? 'guest',
            'method' => $request->method(),
            'path' => $request->path(),
            'ip' => $request->ip(),
            'params' => $request->all()
        ]);

        return $next($request);
    }
}
