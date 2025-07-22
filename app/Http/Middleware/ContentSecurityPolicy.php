<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContentSecurityPolicy
{
    /**
     * Handle an incoming request.
     *
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $csp = "default-src 'self';";
        $csp .= "script-src 'self';";
        $csp .= "style-src 'self';";
        $csp .= "img-src 'self' data: https://bpt001.s3.eu-central-003.backblazeb2.com;";
        $csp .= "font-src 'self';";
        $csp .= "connect-src 'self';";
        $csp .= "frame-ancestors 'self';";
        $csp .= "form-action 'self';";
        $csp .= "object-src 'none';";
        $csp .= "base-uri 'self';";

        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }
}
