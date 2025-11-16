<?php

namespace App\Http\Controllers;

use Throwable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

         try {
            $response = Http::withToken(config('services.mailerlite.api_key'))
                ->post('https://connect.mailerlite.com/api/subscribers', [
                    'email' => $request->email,
                    // 'fields' => [
                    //     'name' => $request->input('name', ''),
                    // ],
                    'groups' => ['120016527765275796'],
                ]);

            if ($response->successful()) {
                Log::info('MailerLite subscription response', [
                    'response_body' => $response->json(),
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Please check your inbox to confirm your subscription.',
                ]);
            }


            // Log the failure response
            Log::warning('MailerLite subscription failed', [
                'email' => $request->email,
                'response_status' => $response->status(),
                'response_body' => $response->body(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to subscribe. Please try again later.',
            ], $response->status());

        } catch (Throwable $e) {
            // Log exception details
            Log::error('Newsletter subscription exception', [
                'email' => $request->email,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Optional: report to an error tracking tool like Sentry
            // report($e);

            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred. Please try again later.',
            ], 500);
        }

        // try {
        //     $response = Http::withToken(config('services.mailerlite.api_key'))
        //         ->post('https://connect.mailerlite.com/api/subscribers', [
        //             'email' => $request->email,
        //             'fields' => [
        //                 'name' => $request->input('name', ''),
        //             ],
        //             'groups' => [ /* Optional group IDs */ ]
        //         ]);

        //     if ($response->successful()) {
        //         return response()->json([
        //             'success' => true,
        //             'message' => 'Successfully subscribed to the newsletter!',
        //         ]);
        //     }

        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Failed to subscribe. ' . $response->json('error.message'),
        //     ], $response->status());

        // } catch (\Exception $e) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'An error occurred while subscribing.',
        //     ], 500);
        // }
    }
}

