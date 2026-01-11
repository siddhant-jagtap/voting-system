<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('admin', function (User $user) {
            return $user->is_admin === true || $user->is_admin === 1;
        });


//        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
//                return (new MailMessage)
//                    ->subject('Verify Email Address')
//                    ->line('This is the email from Aishwarya Enterprise')
//                    ->action('Verify Email Address', $url);
//        });
    }
}
