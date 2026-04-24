<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    
    protected $policies = [
        
    ];

    
    public function boot()
    {
        $this->registerPolicies();

        \Illuminate\Support\Facades\Gate::define('manage', function ($user) {
            return $user->role === 'manager';
        });
    }
}
