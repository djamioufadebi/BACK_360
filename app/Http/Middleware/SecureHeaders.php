<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecureHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Supprimer les en-têtes qui révèlent des infos serveur ou des timestamps
        $response->headers->remove('X-Powered-By');

        $response->headers->remove('Server');

        $response->headers->remove('Last-Modified');

        $response->headers->remove('ETag');

        $response->headers->remove('Date');

        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Anti-clickjacking
        $response->headers->set('X-Frame-Options', 'DENY'); // ou 'SAMEORIGIN'

        // version moderne
        $response->headers->set('Content-Security-Policy', "frame-ancestors 'none';");

        return $response;
    }
}
