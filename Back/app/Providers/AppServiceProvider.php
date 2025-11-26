<?php

namespace App\Providers;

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
    public function boot() {
        // Registrar morphMap para relaciones polimórficas
        \Illuminate\Database\Eloquent\Relations\Relation::morphMap([
            'diploma' => \App\Models\Diploma::class,
            'course' => \App\Models\Course::class,
            'module' => \App\Models\Module::class,
        ]);
    }
}
