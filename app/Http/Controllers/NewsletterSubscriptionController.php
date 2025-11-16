<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsletterSubscriptionRequest;
use App\Services\NewsletterService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NewsletterSubscriptionController extends Controller
{
    public function __construct(
        private NewsletterService $newsletterService
    ) {}

    public function subscribe(NewsletterSubscriptionRequest $request): JsonResponse
    {
        $result = $this->newsletterService->subscribe($request->validated());

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    public function confirm(Request $request, string $token): RedirectResponse|View
    {
        $confirmed = $this->newsletterService->confirm($token);

        if ($confirmed) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Your subscription has been confirmed!'
                ]);
            }

            return view('newsletter.confirmed')->with('success', true);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired confirmation link.'
            ], 404);
        }

        return view('newsletter.confirmed')->with('success', false);
    }

    public function unsubscribe(Request $request): RedirectResponse|View|JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'sometimes|string'
        ]);

        $unsubscribed = $this->newsletterService->unsubscribe(
            $request->email,
            $request->token
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => $unsubscribed,
                'message' => $unsubscribed 
                    ? 'You have been unsubscribed successfully.'
                    : 'Unable to process unsubscribe request.'
            ]);
        }

        return view('newsletter.unsubscribed')->with('success', $unsubscribed);
    }

    public function showUnsubscribeForm(Request $request): View
    {
        return view('newsletter.unsubscribe', [
            'email' => $request->get('email'),
            'token' => $request->get('token')
        ]);
    }

    // API endpoint for getting subscription status
    public function status(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        $subscription = \App\Models\NewsletterSubscription::where('email', $request->email)->first();

        if (!$subscription) {
            return response()->json([
                'subscribed' => false,
                'status' => null
            ]);
        }

        return response()->json([
            'subscribed' => $subscription->isActive(),
            'status' => $subscription->status,
            'confirmed' => $subscription->isConfirmed(),
            'subscribed_at' => $subscription->subscribed_at?->toISOString()
        ]);
    }
}
