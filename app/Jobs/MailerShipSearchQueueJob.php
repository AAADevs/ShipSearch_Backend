<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class MailerShipSearchQueueJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;
    public $maxExceptions = 3;
    public $timeout = 120;
    public $failOnTimeout = true;
    public $payload;
    public $type;
    public $queue;

    /**
     * Create a new job instance.
     */
    public function __construct(array $payload, string $type)
    {
        $this->queue = app()->environment() == 'local' ? 'shipsearch_dev_mailer_queue' : 'shipsearch_mailer_queue';
        $this->payload = $payload;
        $this->type = $type;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Do Not Use. Handling in mailer microservice.
    }
}
