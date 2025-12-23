<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class LogActivity
{
    /**
     * Handle an incoming request.
     * Log POST/PUT/PATCH/DELETE requests for authenticated users.
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            $method = strtoupper($request->method());
            if (!in_array($method, ['POST','PUT','PATCH','DELETE'])) {
                return $response;
            }

            $user = Auth::user();
            $routeName = optional($request->route())->getName();
            $path = $request->path();

            // Create a short description: route name or fallback to method + path
            $action = $routeName ?: ($method . ' ' . $path);

            // Build meta: include request input but remove large/binary fields
            $input = $request->except(['_token','_method','password','password_confirmation']);

            ActivityLog::create([
                'user_id' => $user->getKey() ?? null,
                'route' => $routeName,
                'method' => $method,
                'path' => '/' . ltrim($path, '/'),
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 1000),
                'action' => $action,
                'description' => null,
                'meta' => [
                    'input' => $input,
                    'status' => $response->getStatusCode(),
                ],
            ]);
        } catch (\Throwable $e) {
            // do not break user flow on logging errors
            // optionally write to log file
            \Log::error('Activity log failed: ' . $e->getMessage());
        }

        return $response;
    }
}
