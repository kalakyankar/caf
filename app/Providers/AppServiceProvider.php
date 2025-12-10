<?php

namespace App\Providers;

use App\Models\Cafe;
use App\Models\Collection;
use App\Models\Review;
use App\Policies\CafePolicy;
use App\Policies\CollectionPolicy;
use App\Policies\ReviewPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Cafe::class, CafePolicy::class);
        Gate::policy(Review::class, ReviewPolicy::class);
        Gate::policy(Collection::class, CollectionPolicy::class);
    }
}