<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Http\RedirectResponse;

class HandleSuccessfulLogin
{
    public function handle(Login $event): void
    {
        $user = $event->user;
        
        if ($user->hasRole(['Admin', 'HRD'])) {
            session(['login_redirect_url' => '/admin']);
        } else {
            session(['login_redirect_url' => '/dashboard']);
        }
    }
}