<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use GuzzleHttp\Client;
use DB;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;


class apiJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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
        try {
            // Truncate tables before insertion
            DB::table('api_data')
            ->where('api_data.type', 0)
            ->leftJoin('api_availabilities', 'api_data.id', '=', 'api_availabilities.api_id')
            ->leftJoin('api_tattoo_images', 'api_data.id', '=', 'api_tattoo_images.api_id')
            ->whereNull('api_availabilities.api_id')
            ->whereNull('api_tattoo_images.api_id')
            ->delete();
        

            $apiEndpoint = "http://13.68.218.171:5000/api/tattoo_shops";
            $client = new Client();
            $response = $client->get($apiEndpoint);
            $results = json_decode($response->getBody(), true);

            if (!empty($results)) {
                foreach ($results as $result) {
                    foreach ($result as $data) {
                        $insertData = [
                            'type' => 0,
                            'about' => $data['about'],
                            'address' => $data['address'],
                            'city' => $data['city'],
                            'country' => $data['country'],
                            'country_code' => $data['country_code'],
                            'email' => $data['email'],
                            'facebook_link' => $data['facebook_link'],
                            'google_link' => $data['google_link'],
                            'hourly_rate' => $data['hourly_rate'],
                            'api_id' => $data['id'],
                            'image' => $data['image'],
                            'instagram_link' => $data['instagram_link'],
                            'latitude' => $data['latitude'],
                            'longitude' => $data['longitude'],
                            'name' => $data['name'],
                            'phone_number' => $data['phone_number'],
                            'state' => $data['state'],
                            'website' => $data['website'],
                            'zip_code' => $data['zip_code'],
                        ];

                        // Insert data into 'api_data' table
                        $insertedDataId = DB::table('api_data')->insertGetId($insertData);

                        // Insert 'availabilities' into 'api_availabilities' table
                        if (!empty($data['availabilities'])) {
                            foreach ($data['availabilities'] as $availability) {
                                DB::table('api_availabilities')->insert([
                                    'api_id' => $insertedDataId,
                                    'day' => $availability['day'],
                                    'hours' => $availability['hours'],
                                ]);
                            }
                        }

                        // Insert 'tattoo_images' into 'api_tattoo_images' table
                        if (!empty($data['tattoo_images'])) {
                            foreach ($data['tattoo_images'] as $tattoo_image) {
                                DB::table('api_tattoo_images')->insert([
                                    'api_id' => $insertedDataId,
                                    'type' => 0,
                                    'image' => $tattoo_image,
                                ]);
                            }
                        }

                        // Insert 'piercing_images' into 'api_tattoo_images' table
                        if (!empty($data['piercing_images'])) {
                            foreach ($data['piercing_images'] as $piercing_image) {
                                DB::table('api_tattoo_images')->insert([
                                    'api_id' => $insertedDataId,
                                    'type' => 1,
                                    'image' => $piercing_image,
                                ]);
                            }
                        }
                    }
                }
            }

            Log::info('API data successfully fetched and inserted.');
        } catch (RequestException $e) {
            Log::error('Failed to fetch data from the API: ' . $e->getMessage());
            throw $e;
        } catch (\Exception $e) {
            Log::error('An error occurred during API data processing: ' . $e->getMessage());
            throw $e;
        }
    }

}
