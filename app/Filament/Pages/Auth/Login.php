<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Form;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Checkbox;
use Illuminate\Support\Facades\Session;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Auth\Login as BaseLogin;
use Filament\Forms\Components\Actions\Action;
use Illuminate\Validation\ValidationException;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;

class Login extends BaseLogin
{
    public function getHeading(): string
    {
        return __('Welcome back 👋');
    }

    public function getSubheading(): string
    {
        return __('Sign in to your account to access your space');
    }

   public function form(Form $form): Form
    {
        return $form
            ->schema([
                $this->getEmailFormComponent()
                    ->label('Email')
                    ->placeholder('your-email@example.com')
                    ->extraInputAttributes(['class' => 'custom-input-class']),
                
                $this->getPasswordFormComponent()
                    ->label('Password')
                    ->placeholder('Password')
                    ->extraInputAttributes(['class' => 'custom-input-class']),
                
                $this->getRememberFormComponent()
                    ->label('Remember me'),
                
                
            ])
            ->statePath('data');
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->email()
            ->required()
            ->autocomplete()
            ->autofocus();
    }

    protected function getRememberFormComponent(): Component
    {
        return Checkbox::make('remember')
            ->label('Remember me');
    }

    public function getViewData(): array
    {
        return [
            'logo' => asset('images/4Kiddos-logo.webp'),
            'features' => [
                [
                    'icon' => 'heroicon-o-ticket',
                    'title' => 'Flexible Ticketing',
                    'description' => 'Support for tiered, donation-based, and product sales with customizable pricing and capacity',
                ],
                [
                    'icon' => 'heroicon-o-cog',
                    'title' => 'Auto Workflow',
                    'description' => 'Connect with CRM and automate tasks using webhooks and integrations',
                ],
                [
                    'icon' => 'heroicon-o-chart-bar',
                    'title' => 'Smart Dashboard',
                    'description' => 'Track revenue, page views, and sales with detailed analytics and exportable reports',
                ],
            ],
        ];
    }

    // protected static string $view = 'filament.pages.auth.login';
}