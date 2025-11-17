<?php

namespace WncmsApi\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ValidateApiToken
{
    public function handle(Request $request, Closure $next)
    {
        // Logic will be added later
        // - extract token
        // - validate
        // - attach token model to request

        return $next($request);
    }
}
