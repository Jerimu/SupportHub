<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforceHttps
{
    /**
     * Redirect insecure requests to HTTPS and add an HSTS header to secure responses.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('app.force_https')) {
            return $next($request);
        }

        if (! $request->secure()) {
            return redirect()->secure(
                $request->getRequestUri(),
                $request->isMethodSafe() ? Response::HTTP_MOVED_PERMANENTLY : Response::HTTP_PERMANENTLY_REDIRECT,
            );
        }

        $response = $next($request);

        $response->headers->set('Strict-Transport-Security', 'max-age=31536000');

        return $response;
    }
}
