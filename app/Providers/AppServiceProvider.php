<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Services\EmailVerificationService;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\ValidationException;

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
        Event::listen(
            'portfolio.user.registered',
            function (User $user) {

                try {
                    app(EmailVerificationService::class)
                        ->send($user);

                    session()->flash(
                        'status',
                        'Verification code has been sent.'
                    );
                } catch (ValidationException $e) {

                    session()->flash(
                        'status',
                        $e->errors()['code'][0]
                    );
                }
            }
        );
    }
}
