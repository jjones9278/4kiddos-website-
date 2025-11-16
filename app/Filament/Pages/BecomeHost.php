<?php

// app/Filament/Pages/BecomeHost.php
namespace App\Filament\Pages;

use App\Models\HostProfile;
use App\Models\Wallet;
use App\Notifications\NewHostRequestNotification;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class BecomeHost extends Page implements Forms\Contracts\HasForms
{
    use InteractsWithForms;
    
    protected static ?string $navigationIcon = 'heroicon-o-user-plus';
    protected static ?string $navigationLabel = 'Become a Host';
    protected static ?string $title = 'Become an Event Host';
    protected static string $view = 'filament.pages.become-host';
    
    public static function shouldRegisterNavigation(): bool
    {
        // Only show navigation item for attendees or users without a function yet
        return auth()->check() && (auth()->user()->function === 'attendee' || auth()->user()->function === null);
    }
    
    public function mount(): void
    {
        // Redirect if user is already a host or admin
        if (auth()->user()->isAdmin()) {

            redirect()->route('filament.admin.pages.dashboard');

        }elseif (auth()->user()->isHost()) {     

            redirect()->route('filament.admin.pages.host-dashboard');

        }
        
        $this->form->fill();
    }
    
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make('Business Information')
                    ->schema([
                        Forms\Components\TextInput::make('business_name')
                            ->label('Business/Organization Name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone_number')
                            ->label('Contact Phone Number')
                            ->tel()
                            ->required(),
                        Forms\Components\Textarea::make('business_description')
                            ->label('Tell us about your business/organization')
                            ->required()
                            ->columnSpanFull()
                            ->maxLength(1000),
                        
                        Forms\Components\TextInput::make('website')
                            ->label('Website (optional)')
                            ->url()
                            ->columnSpanFull()
                            ->maxLength(255),
                    ]),
                Forms\Components\Fieldset::make('Event Experience')
                    ->schema([
                        Forms\Components\Textarea::make('event_experience')
                            ->label('Tell us about your experience hosting events')
                            ->helperText('What types of events have you organized before?')
                            ->nullable()
                            ->columnSpanFull(),
                        Forms\Components\Checkbox::make('terms_accepted')
                            ->label('I agree to the Terms of Service for Event Hosts')
                            ->helperText('You will be responsible for your events and attendee management')
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }
    
    public $data = [];
    
    public function submit(): void
    {
        $data = $this->form->getState();
        // dd($data);
        
        // Update user role to host
        $user = Auth::user();
        $user->function = 'host';
        $user->save();
        
        // Create host profile
        HostProfile::create([
            'user_id' => $user->id,
            'business_name' => $data['business_name'],
            'business_description' => $data['business_description'],
            'phone_number' => $data['phone_number'],
            'website' => $data['website'] ?? null,
            'event_experience' => $data['event_experience'],
            'approval_status' => 'pending',
        ]);
        
        // Create wallet for host
        Wallet::create([
            'user_id' => $user->id,
            'balance' => 0,
        ]);
        
        // Notify admins about new host request
        // foreach (User::where('role', 'admin')->get() as $admin) {
        //     $admin->notify(new NewHostRequestNotification($user));
        // }
        
        // Show success notification
        Notification::make()
            ->title('Host application submitted')
            ->body('Your application has been submitted and is pending review by our team.')
            ->success()
            ->send();
            
        // Redirect to the host dashboard
        redirect()->route('filament.admin.pages.host-dashboard');
    }
}
