<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanonicalUrl
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('production')) {
            $canonical = parse_url((string) config('app.url'));
            $canonicalHost = $canonical['host'] ?? null;
            $canonicalScheme = $canonical['scheme'] ?? 'https';

            if ($canonicalHost && in_array($canonicalScheme, ['http', 'https'], true)) {
                $canonicalPort = isset($canonical['port']) ? ':'.$canonical['port'] : '';
                $canonicalUrl = $canonicalScheme.'://'.$canonicalHost.$canonicalPort.$request->getRequestUri();

                if ($request->getHost() !== $canonicalHost || $request->getScheme() !== $canonicalScheme) {
                    return redirect()->away($canonicalUrl, Response::HTTP_PERMANENTLY_REDIRECT);
                }
            }
        }

        return $next($request);
    }
}
