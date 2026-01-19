<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class AiGenerator implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $apiUrl;
    protected $apiData;

    public function __construct($apiUrl, $apiData)
    {
        $this->apiUrl = $apiUrl;
        $this->apiData = $apiData;
    }

    public function handle(): void
    {
        $response = Http::post($this->apiUrl, $this->apiData);

        if ($response->successful()) {
        } else {
        }
    }
}
