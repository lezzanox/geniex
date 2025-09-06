<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
//use romanzipp\QueueMonitor\Traits\IsMonitored;

class ProcessWebhookJob implements ShouldQueue
{
    // use  IsMonitored;
    public function handle(array $payload)
    {

        // Process the webhook payload asynchronously
        // Perform actions based on the webhook data
    }
}
