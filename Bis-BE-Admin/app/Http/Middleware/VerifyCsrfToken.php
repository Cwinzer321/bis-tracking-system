<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'api/login',
        'api/register-supir',
        'api/supir/*',
    ];

    /**
     * Determine if the session and input CSRF tokens match.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function tokensMatch($request)
    {
        // Allow if route is excluded
        if ($this->inExceptArray($request)) {
            return true;
        }

        // Get token from request (check multiple sources)
        $token = $request->input('_token') 
              ?: $request->header('X-CSRF-TOKEN')
              ?: $request->header('X-XSRF-TOKEN');

        // If no token provided, return false
        if (!$token) {
            \Log::warning('CSRF token missing', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'session_id' => $request->session()->getId(),
                'has_session' => $request->hasSession(),
            ]);
            return false;
        }

        // Check if tokens match
        $sessionToken = $request->session()->token();
        
        if (!hash_equals($sessionToken, $token)) {
            \Log::warning('CSRF token mismatch', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'session_token' => substr($sessionToken, 0, 10) . '...',
                'request_token' => substr($token, 0, 10) . '...',
                'session_id' => $request->session()->getId(),
            ]);
            return false;
        }

        return true;
    }
}
