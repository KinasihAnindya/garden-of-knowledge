<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetPublicCacheHeaders
{
    /**
     * Allow Vercel Edge CDN to cache anonymous public GET pages briefly.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethodCacheable() && ! $request->user() && $response->getStatusCode() === 200) {
            $response->headers->set('Cache-Control', 'public, max-age=0, s-maxage=60, stale-while-revalidate=300');
        }

        return $response;
    }
}
