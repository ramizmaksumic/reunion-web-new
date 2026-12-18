<?php

namespace App\Providers;

use App\Http\Middleware\AdminOnly;
use App\View\Composers\HomeComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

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
        View::composer('home', HomeComposer::class);
        Livewire::addPersistentMiddleware([AdminOnly::class]);
    }
}
