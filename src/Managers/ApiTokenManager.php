<?php

namespace WncmsApi\Managers;

use WncmsApi\Models\ApiToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiTokenManager
{
    protected function getModelClass(): string
    {
        return ApiToken::class;
    }

    public function findByToken(string $token): ?ApiToken
    {
        return ApiToken::where('token', $token)->first();
    }

    /**
     * Check if token can be used.
     * Accepts ApiToken|string|null
     */
    public function check(ApiToken|string|null $token): bool
    {
        // Convert string → model
        if (is_string($token)) {
            $token = $this->findByToken($token);
        }

        // null token = fail
        if (!$token) {
            return false;
        }

        // No limit = always OK
        if ($token->limit === null) {
            return true;
        }

        // Limited → ensure remaining > 0
        return $token->remaining > 0;
    }

    /**
     * Deduct usage
     */
    public function called(ApiToken|string|null $token): void
    {
        if (is_string($token)) {
            $token = $this->findByToken($token);
        }

        if (!$token || $token->limit === null) {
            return;
        }

        DB::table('api_tokens')
            ->where('id', $token->id)
            ->where('remaining', '>', 0)
            ->decrement('remaining', 1);
    }

    /**
     * Log request
     * Accepts null token safely
     */
   public function log(ApiToken|string|null $token, Request $request, ?int $statusCode = null, ?int $responseTimeMs = null): void
{
    // Convert string → model
    if (is_string($token)) {
        $token = $this->findByToken($token);
    }

    // Determine client domain
    $origin = $request->headers->get('origin');
    $referer = $request->headers->get('referer');

    $clientDomain = null;

    if (!empty($origin)) {
        $clientDomain = parse_url($origin, PHP_URL_HOST) ?: null;
    } elseif (!empty($referer)) {
        $clientDomain = parse_url($referer, PHP_URL_HOST) ?: null;
    }

    // Extract safe params (remove api_token)
    $params = $request->except('api_token');
    $paramsJson = !empty($params) ? json_encode($params, JSON_UNESCAPED_UNICODE) : null;

    try {
        DB::table('api_logs')->insert([
            'api_token_id'       => $token?->id,
            'user_id'            => $token?->user_id,
            'host'               => $request->getHost(),       // your domain being hit
            'client'             => $clientDomain,             // external website calling you
            'endpoint'           => $request->path(),          // clean endpoint only
            'method'             => $request->method(),
            'status_code'        => $statusCode,
            'response_time_ms'   => $responseTimeMs,
            'ip'                 => $request->ip(),
            'user_agent'         => $request->userAgent(),
            'params'             => $paramsJson,               // null or JSON
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);
    } catch (\Throwable $e) {
        logger()->error('API Log Error', ['error' => $e->getMessage()]);
    }
}

}
