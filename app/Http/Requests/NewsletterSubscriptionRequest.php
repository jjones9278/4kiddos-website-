<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsletterSubscriptionRequest  extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email:dns',
                'max:255',
                Rule::unique('newsletter_subscriptions', 'email')
                    ->where('status', '!=', 'unsubscribed')
            ],
            'source' => 'sometimes|string|max:50',
            'preferences' => 'sometimes|array',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already subscribed to our newsletter.',
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim($this->email)),
            'source' => $this->source ?? 'website',
        ]);
    }
}