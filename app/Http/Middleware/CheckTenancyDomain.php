<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Symfony\Component\HttpFoundation\Response;

class CheckTenancyDomain
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $centralDomains = config('tenancy.central_domains', []);

        // If on central domain, skip tenancy initialization
        if (in_array($host, $centralDomains)) {
            return $next($request);
        }

        // Otherwise, initialize tenancy
        return app(InitializeTenancyByDomain::class)->handle($request, $next);
    }
}
