<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ProcessAiImageTask implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $taskId;
    protected $cacheKey;
    protected $userid;

    public $timeout = 600;

    public function __construct($taskId, $cacheKey, $userid)
    {
        $this->taskId = $taskId;
        $this->cacheKey = $cacheKey;
        $this->userid = $userid;
    }

    public function handle(): void
    {
        $client = new Client();
        $upscaleApi = "http://13.68.218.171:5000/api/upscale-image";
        $retryInterval = 30;
        $task_id = $this->taskId;
        if (!$task_id) {
            return;
        }

        $upscaleTaskIds = [];
        for ($index = 1; $index <= 4; $index++) {
            $data2 = [
                "task_id" => $task_id,
                "image_index" => (string)$index
            ];

            $success = false;

            while (!$success) {
                try {
                    $response = $client->post($upscaleApi, [
                        'json' => $data2,
                    ]);

                    $body = $response->getBody()->getContents();
                    $responseData = json_decode($body, true);

                    if ($responseData['status'] === "success") {
                        $cachedImages = Cache::get('ai_images', []);
                        $cachedImages[] = $responseData['task_id'];
                        Cache::put('ai_images', $cachedImages, now()->addHours(2));
                        $upscaleTaskIds[] = $responseData['task_id'];
                        $sessionImages = Session::get('ai_images', []);
                        $sessionImages[] = $responseData['task_id'];
                        Session::put('ai_images', $sessionImages);

                        $success = true;
                    } elseif ($responseData['status'] === "failed") {
                    } else {
                    }
                } catch (\Exception $e) {
                }

                if (!$success) {
                    sleep($retryInterval);
                }
            }

            if (!$success) {
                break;
            }
        }
        if (!empty($upscaleTaskIds)) {
            $cacheKey = $this->cacheKey;
            $userid = $this->userid;
            ProcessAiImage::dispatch($upscaleTaskIds, $cacheKey, $userid);
        }
    }

    public function retryUntil()
    {
        return now()->addMinutes(10);
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Exception $exception)
    {
        // Log detailed information about the failure
    }
}
