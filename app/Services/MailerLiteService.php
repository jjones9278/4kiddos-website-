<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class MailerLiteService
{
    private $apiToken;
    private $baseUrl = 'https://connect.mailerlite.com/api';

    public function __construct()
    {
        $this->apiToken = config('services.mailerlite.api_key');
    }

    /**
     * Add or update subscriber
     */
    public function addSubscriber($email, $fields = [], $tags = [])
    {
        try {
            // Prepare tag IDs if tags are provided
            $tagIds = [];
            if (!empty($tags)) {
                foreach ($tags as $tagName) {
                    $tagId = $this->createOrGetTag($tagName);
                    if ($tagId) {
                        $tagIds[] = $tagId;
                    }
                }
            }

            $data = [
                'email' => $email,
                'fields' => $fields,
                'status' => 'active'
            ];

            // Add tags to the initial request if we have tag IDs
            if (!empty($tagIds)) {
                $data['tags'] = $tagIds;
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])->post("{$this->baseUrl}/subscribers", $data);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('MailerLite API Error: ' . $response->body());
            return false;
        } catch (Exception $e) {
            Log::error('MailerLite Service Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Add tags to subscriber
     */
    public function addTagsToSubscriber($subscriberId, $tags)
    {
        try {
            // Create tags first if they don't exist and get their IDs
            $tagIds = [];
            foreach ($tags as $tagName) {
                $tagId = $this->createOrGetTag($tagName);
                if ($tagId) {
                    $tagIds[] = $tagId;
                }
            }

            // Assign tags to subscriber using tag IDs
            if (!empty($tagIds)) {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ])->post("{$this->baseUrl}/subscribers/{$subscriberId}/tags", [
                    'tags' => $tagIds
                ]);

                if (!$response->successful()) {
                    Log::error("Failed to add tags to subscriber {$subscriberId}: " . $response->body());
                }
            }
        } catch (Exception $e) {
            Log::error('MailerLite Tag Error: ' . $e->getMessage());
        }
        // try {
        //     foreach ($tags as $tagName) {
        //         $response = Http::withHeaders([
        //             'Authorization' => 'Bearer ' . $this->apiToken,
        //             'Content-Type' => 'application/json',
        //             'Accept' => 'application/json'
        //         ])->post("{$this->baseUrl}/subscribers/{$subscriberId}/tags", [
        //             'name' => $tagName
        //         ]);

        //         if (!$response->successful()) {
        //             Log::error("Failed to add tag '{$tagName}' to subscriber {$subscriberId}: " . $response->body());
        //         }
        //     }
        // } catch (Exception $e) {
        //     Log::error('MailerLite Tag Error: ' . $e->getMessage());
        // }
    }

    /**
     * Create or get existing tag
     */
    private function createOrGetTag($tagName)
    {
        try {
            // Try to create the tag first
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])->post("{$this->baseUrl}/tags", [
                'name' => $tagName
            ]);

            if ($response->successful()) {
                return $response->json()['data']['id'];
            }

            // If creation failed, try to find existing tag
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Accept' => 'application/json'
            ])->get("{$this->baseUrl}/tags", [
                'filter[name]' => $tagName
            ]);

            if ($response->successful()) {
                $tags = $response->json()['data'];
                foreach ($tags as $tag) {
                    if ($tag['name'] === $tagName) {
                        return $tag['id'];
                    }
                }
            }

            return null;
        } catch (Exception $e) {
            Log::error('MailerLite Create Tag Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Update subscriber fields
     */
    public function updateSubscriber($email, $fields = [], $tags = [])
    {
        try {
            $data = [
                'fields' => $fields
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])->put("{$this->baseUrl}/subscribers/{$email}", $data);

            if ($response->successful()) {
                $subscriber = $response->json();
                
                // Add tags if provided
                if (!empty($tags)) {
                    $this->addTagsToSubscriber($subscriber['data']['id'], $tags);
                }

                return $subscriber;
            }

            Log::error('MailerLite Update Error: ' . $response->body());
            return false;
        } catch (Exception $e) {
            Log::error('MailerLite Update Service Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get subscriber by email
     */
    public function getSubscriber($email)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Accept' => 'application/json'
            ])->get("{$this->baseUrl}/subscribers/{$email}");

            if ($response->successful()) {
                return $response->json();
            }

            return false;
        } catch (Exception $e) {
            Log::error('MailerLite Get Subscriber Error: ' . $e->getMessage());
            return false;
        }
    }
}