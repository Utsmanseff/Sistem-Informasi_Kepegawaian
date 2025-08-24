<?php

namespace App\Filament\Pages;

use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Support\Facades\Auth; 
use App\Models\User;

class CustomLogin extends BaseLogin
{

    /**
     * Get the redirect path for the authenticated user.
     */
    protected function redirectPath(): string
    {
        /** @var User $user */ 
        $user = Auth::user(); 

        if ($user && method_exists($user, 'hasRole')) {
            if ($user->hasRole(['Admin', 'HRD'])) {
                return parent::redirectPath();
            }
            else {
                return '/dashboard'; 
            }
        }

        return parent::redirectPath();
    }
}