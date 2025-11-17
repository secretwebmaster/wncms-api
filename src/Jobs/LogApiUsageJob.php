<?php

namespace WncmsApi\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class LogApiUsageJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public $event;

    public function __construct($event)
    {
        $this->event = $event;
    }

    public function handle(): void
    {
        // Will contain DB log writing logic
    }
}
