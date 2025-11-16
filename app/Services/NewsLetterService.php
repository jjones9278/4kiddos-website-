<?php

namespace App\Services;

use App\Models\NewsletterSubscription;
use App\Mail\NewsletterConfirmation;
use App\Mail\NewsletterWelcome;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class NewsletterService
{
    public function subscribe(array $data): array
    {
        // Rate limiting per IP
        $key = 'newsletter-subscribe:' . request()->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return [
                'success' => false,
                'message' => 'Too many subscription attempts. Please try again later.',
                'errors' => ['email' => ['Rate limit exceeded']]
            ];
        }

        RateLimiter::hit($key, 300); // 5 minutes

        try {
            // Check if email was previously unsubscribed
            $existingSubscription = NewsletterSubscription::where('email', $data['email'])->first();
            
            if ($existingSubscription) {
                if ($existingSubscription->status === NewsletterSubscription::STATUS_UNSUBSCRIBED) {
                    // Resubscribe
                    $existingSubscription->resubscribe();
                    $subscription = $existingSubscription;
                } else {
                    return [
                        'success' => false,
                        'message' => 'This email is already subscribed.',
                        'errors' => ['email' => ['Email already subscribed']]
                    ];
                }
            } else {
                // Create new subscription
                $subscription = NewsletterSubscription::create([
                    'email' => $data['email'],
                    'status' => config('newsletter.require_confirmation', true) 
                        ? NewsletterSubscription::STATUS_PENDING 
                        : NewsletterSubscription::STATUS_ACTIVE,
                    'subscription_source' => $data['source'] ?? 'website',
                    'preferences' => $data['preferences'] ?? null,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }

            // Send appropriate email
            if (config('newsletter.require_confirmation', true) && !$subscription->isConfirmed()) {
                // Mail::to($subscription->email)->queue(new NewsletterConfirmation($subscription));
                
                return [
                    'success' => true,
                    'message' => 'Successfully subscribed to our newsletter!', // 'Please check your email to confirm your subscription.',
                    'requires_confirmation' => false // true
                ];
            } else {
                // Mail::to($subscription->email)->queue(new NewsletterWelcome($subscription));
                
                // return [
                //     'success' => true,
                //     'message' => 'Successfully subscribed to our newsletter!',
                //     'requires_confirmation' => false
                // ];
            }

        } catch (\Exception $e) {
            Log::error('Newsletter subscription failed', [
                'email' => $data['email'],
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'An error occurred. Please try again.',
                'errors' => ['email' => ['Subscription failed']]
            ];
        }
    }

    public function confirm(string $token): bool
    {
        $subscription = NewsletterSubscription::where('confirmation_token', $token)
            ->where('status', NewsletterSubscription::STATUS_PENDING)
            ->first();

        if (!$subscription) {
            return false;
        }

        $subscription->confirm();
        
        // Send welcome email
        // Mail::to($subscription->email)->queue(new NewsletterWelcome($subscription));

        return true;
    }

    public function unsubscribe(string $email, string $token = null): bool
    {
        $query = NewsletterSubscription::where('email', $email);
        
        if ($token) {
            $query->where('confirmation_token', $token);
        }
        
        $subscription = $query->first();

        if (!$subscription) {
            return false;
        }

        $subscription->unsubscribe();
        return true;
    }

    public function getSubscriptionStats(): array
    {
        return [
            'total' => NewsletterSubscription::count(),
            'active' => NewsletterSubscription::active()->count(),
            'pending' => NewsletterSubscription::where('status', NewsletterSubscription::STATUS_PENDING)->count(),
            'unsubscribed' => NewsletterSubscription::where('status', NewsletterSubscription::STATUS_UNSUBSCRIBED)->count(),
            'recent_subscriptions' => NewsletterSubscription::where('subscribed_at', '>=', now()->subDays(30))->count(),
        ];
    }

    public function exportSubscribers(array $filters = []): \Illuminate\Database\Eloquent\Collection
    {
        $query = NewsletterSubscription::query();

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['confirmed_only']) && $filters['confirmed_only']) {
            $query->confirmed();
        }

        if (isset($filters['date_from'])) {
            $query->where('subscribed_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('subscribed_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('subscribed_at', 'desc')->get();
    }
}