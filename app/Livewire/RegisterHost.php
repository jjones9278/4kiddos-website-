<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\MailerLiteService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class RegisterHost extends Component
{
    public $name = '';
    public $lastName = '';
    public $email = '';
    public $city = '';
    public $state = '';
    public $password = '';
    public $password_confirmation = '';
    public $child_ages = '';
    public $event_interests = [];
    public $referral_source = '';
    public $affiliate_interest = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'lastName' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'city' => 'required|string|max:255',
        'state' => 'required|string|max:255',
        'password' => 'required|string|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
        'password_confirmation' => 'required|string|min:8',
        'child_ages' => 'nullable|string|max:255',
        'event_interests' => 'nullable|array',
        'referral_source' => 'nullable|string|max:255',
        'affiliate_interest' => 'boolean',
    ];

    protected $messages = [
        'name.required' => 'First name is required',
        'lastName.required' => 'Last name is required',
        'email.required' => 'Email address is required',
        'email.email' => 'Please enter a valid email address',
        'email.unique' => 'This email is already registered',
        'city.required' => 'City is required',
        'state.required' => 'State is required',
        'password.required' => 'Password is required',
        'password.min' => 'Password must be at least 8 characters',
        'password.confirmed' => 'Password confirmation does not match',
        'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, and one number',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function submit()
    {
        $validatedData = $this->validate();

        try {
            // Create the user
            $user = User::create([
                'name' => $validatedData['name'] . ' ' . $validatedData['lastName'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['password']),
                'function' => 'attendee', // Default function/role
                'city' => $validatedData['city'],
                'state' => $validatedData['state'],
                'child_ages' => $validatedData['child_ages'],
                'event_interests' => $validatedData['event_interests'] ? json_encode($validatedData['event_interests']) : null,
                'referral_source' => $validatedData['referral_source'],
                'affiliate_interest' => $validatedData['affiliate_interest'],
            ]);

            // Log the user in
            auth()->login($user);

            // Show success message
            session()->flash('success', 'Registration successful! Welcome to 4kiddos!');

            // Redirect to attendee dashboard
            return redirect()->route('filament.admin.pages.attendee-dashboard-view');

        } catch (\Exception $e) {
            Log::error('Registration error: ' . $e->getMessage());
            session()->flash('error', 'Registration failed. Please try again.');
        }
    }

    public function render()
    {
        return view('livewire.register-host');
    }
}