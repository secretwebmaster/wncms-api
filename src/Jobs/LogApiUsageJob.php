<?php

namespace WncmsApi\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\App;
use WncmsApi\Managers\ApiTokenManager;

class LogApiUsageJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public array $event;

    public function __construct(array $event)
    {
        $this->event = $event;
    }

    public function handle(): void
    {
        /** @var ApiTokenManager $manager */
        $manager = App::make(ApiTokenManager::class);

        $token = $this->event['token'] ?? null;
        $request = $this->event['request'] ?? null;
        $status = $this->event['status'] ?? null;

        if ($request) {
            $manager->log(
                token: $token,
                request: $request,
                statusCode: $status,
                responseTimeMs: null
            );
        }
    }
}
