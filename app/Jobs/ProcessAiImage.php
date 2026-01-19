<?php

namespace App\Jobs;

use App\Models\AiImage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cookie;
use App\Models\AiRequest;

class ProcessAiImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $taskIds;
    protected $cacheKey;
    protected $userid;



    public $timeout = 600; // 10 min

    /**
     * Create a new job instance.
     */
    public function __construct(array $taskIds, $cacheKey, $userid)
    {
        $this->taskIds = $taskIds;
        $this->cacheKey = $cacheKey;
        $this->userid = $userid;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $client = new Client();
        $aiImageApi = "http://13.68.218.171:5000/api/ai-image";
        $retryInterval = 30; // Retry interval in seconds
        $cacheKey = $this->cacheKey;
        $userid = $this->userid;
        foreach ($this->taskIds as $taskId) {
            $data = [
                "enhance_prompt" => true,
                "task_id" => $taskId
            ];

            $success = false;

            while (!$success) {
                try {
                    $response = $client->post($aiImageApi, [
                        'json' => $data,
                    ]);

                    $body = $response->getBody()->getContents();
                    $responseData = json_decode($body, true);

                    if ($responseData['status'] === "finished") {
                        if (isset($responseData['task_result']['discord_image_url'])) {
                            $discordImageUrl = $responseData['task_result']['discord_image_url'];
                            $cachedImages = Cache::get('aiImages', []);
                            $cachedImages[] = $discordImageUrl;
                            Cache::put('aiImages', $cachedImages, now()->addHours(2));
                            AiRequest::create([
                                'image_id' => $cacheKey,
                                'image' => $discordImageUrl,
                                "user_id"=>$userid
                            ]);
                            $sessionImages = session()->get('aiImages', []);
                            $sessionImages[] = $discordImageUrl;
                            session()->put('aiImages', $sessionImages);
                            $cookieName = 'aiImages';
                            $existingValues = Cookie::get($cookieName) ? json_decode(Cookie::get($cookieName), true) : [];
                            $existingValues[] = $discordImageUrl;
                            Cookie::queue(Cookie::make($cookieName, json_encode($existingValues), 120)); // 120 minutes
                            $success = true;
                        } else {
                        }
                    } elseif ($responseData['status'] === "processing") {
                    } elseif ($responseData['status'] === "pending") {
                    } else {
                    }
                } catch (\Exception $e) {
                }

                if (!$success) {
                    sleep($retryInterval); // Sleep before retrying
                }
            }
        }
        if ($success) {
            Cache::put('aiImageStatus', 'Image created successfully!', now()->addHours(5));
        }
    }
}
