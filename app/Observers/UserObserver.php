<?php

namespace App\Observers;

use App\Models\User;
use App\Services\MailerLiteService;
use Illuminate\Support\Facades\Log;

class UserObserver
{
    protected $mailerLiteService;

    public function __construct(MailerLiteService $mailerLiteService)
    {
        $this->mailerLiteService = $mailerLiteService;
    }

    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        $this->syncToMailerLite($user);
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        // Only sync if email or relevant fields changed
        if ($user->isDirty(['email', 'name', 'city', 'state', 'function', 'child_ages', 'event_interests', 'referral_source', 'affiliate_interest'])) {
            $this->syncToMailerLite($user);
        }
    }

    /**
     * Sync user to MailerLite
     */
    private function syncToMailerLite(User $user): void
    {
        try {
            // Prepare custom fields
            $fields = [
                'name' => $user->name,
                'city' => $user->city,
                'state' => $user->state,
                'child_ages' => $user->child_ages,
                'event_interests' => is_array($user->event_interests) ? implode(', ', $user->event_interests) : $user->event_interests,
                'referral_source' => $user->referral_source,
                'affiliate_interest' => $user->affiliate_interest ? 'Yes' : 'No',
                'user_role' => $user->function,
                'registration_date' => $user->created_at->format('Y-m-d H:i:s'),
            ];

            // Prepare tags
            $tags = ['User']; // Default tag
            
            // Add role-specific tags
            switch ($user->function) {
                case 'host':
                    $tags[] = 'Host';
                    break;
                case 'attendee':
                    $tags[] = 'Attendee';
                    break;
            }

            // Add interest-based tags
            if ($user->event_interests) {
                $interests = is_array($user->event_interests) ? $user->event_interests : json_decode($user->event_interests, true);
                if ($interests) {
                    foreach ($interests as $interest) {
                        $tags[] = ucfirst(str_replace('_', ' ', $interest));
                    }
                }
            }

            // Add affiliate interest tag
            if ($user->affiliate_interest) {
                $tags[] = 'Affiliate Interest';
            }

            // Sync to MailerLite
            $result = $this->mailerLiteService->addSubscriber($user->email, $fields, $tags);

            if ($result) {
                Log::info("User {$user->id} synced to MailerLite successfully");
            } else {
                Log::error("Failed to sync user {$user->id} to MailerLite");
            }
        } catch (\Exception $e) {
            Log::error("Error syncing user {$user->id} to MailerLite: " . $e->getMessage());
        }
    }
}