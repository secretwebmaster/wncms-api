<?php

namespace WncmsApi\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use WncmsApi\Managers\ApiTokenManager;
use WncmsApi\Jobs\LogApiUsageJob;

class ValidateApiToken
{
    protected ApiTokenManager $manager;

    public function __construct(ApiTokenManager $manager)
    {
        $this->manager = $manager;
    }

    public function handle(Request $request, Closure $next)
    {
        $tokenString = $this->extractToken($request);

        if (empty($tokenString)) {
            return response()->json(['error' => 'Missing API token'], 401);
        }

        // Load model
        $apiToken = $this->manager->findByToken($tokenString);

        if (!$apiToken) {
            return response()->json(['error' => 'Invalid API token'], 401);
        }

        if (!$apiToken->is_active) {
            return response()->json(['error' => 'API token disabled'], 403);
        }

        if ($apiToken->expires_at && now()->greaterThan($apiToken->expires_at)) {
            return response()->json(['error' => 'API token expired'], 403);
        }

        // Limit check (manager)
        if (!$this->manager->check($apiToken)) {
            return response()->json(['error' => 'API limit exceeded'], 429);
        }

        // Attach to request
        $request->attributes->set('apiToken', $apiToken);

        // Continue execution
        $response = $next($request);

        // After response → deduct usage
        $this->manager->called($apiToken);

        // Log usage (async event object)
        dispatch(new LogApiUsageJob([
            'token' => $apiToken,
            'request' => $request,
            'status' => method_exists($response, 'getStatusCode') ? $response->getStatusCode() : null,
        ]));

        return $response;
    }

    protected function extractToken(Request $request)
    {
        $header = $request->header('Authorization');

        if ($header && str_starts_with($header, 'Bearer ')) {
            return substr($header, 7);
        }

        return $request->query('token') ?? $request->input('token');
    }
}
