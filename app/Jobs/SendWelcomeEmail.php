<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class SendWelcomeEmail implements ShouldQueue
{
    use Queueable;

    public $timeout = 3;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Lógica de negocio
        try {
            Http::timeout($this->timeout)
                ->get('https://tools-httpstatus.pickup-services.com/200?sleep=2000');
        } catch (ConnectionException $e) {
            info(" El job falló como se esperaba: ", $e->getMessage());
        }

        info('Job Finalizado');
    }
}
