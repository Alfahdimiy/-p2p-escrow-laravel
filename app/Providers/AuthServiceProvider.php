<?php

namespace App\Providers;

use App\Models\EscrowTrade;
use App\Policies\EscrowTradePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        EscrowTrade::class => EscrowTradePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
