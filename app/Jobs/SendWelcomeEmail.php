<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use DateTime;

class SendWelcomeEmail implements ShouldQueue
{
    use Queueable;

    // Tiempo que tarda en ejecutarse un job
    public $timeout = 2;

    // Opción 1 - Cantidad de reintentos si un job falla
    public $tries = 10;

    // Opcio 1 - Tiempo de espera entre cada reintento
    // public $backoff = 5;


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
                ->get('https://tools-httpstatus.pickup-services.com/200?sleep=3000');
        } catch (ConnectionException $e) {
            info(" El job falló como se esperaba: ". $e->getMessage());

            throw $e;
        }

        info('Job Finalizado');
    }

    // Opción 2 Tries - Hace intentos por la cantidad de tiempo hasta que el job se ejecute correctamente 
    // public function retryUntil(): DateTime
    // {
    //     info('reintentando');
    //     return now()->addMinute();
    // }

    // Opción 2 Backoff - Tiempo de espera entre cada reintento
    public function backoff(): array
    {
        return [1, 5, 10];
    }
}
