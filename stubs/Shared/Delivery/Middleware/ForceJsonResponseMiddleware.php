<?php

declare(strict_types=1);

namespace Modules\Shared\Delivery\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForceJsonResponseMiddleware
{
    /**
     * Force all incoming requests to accept JSON responses.
     *
     * @param  Request  $request  The current HTTP request.
     * @param  Closure  $next  The next middleware.
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $request->headers->set('Accept', 'application/json');

        return $next($request);
    }
}
