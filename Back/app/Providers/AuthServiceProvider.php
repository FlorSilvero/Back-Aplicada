<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

// Importar los modelos
use App\Models\Material;
use App\Models\Course;
use App\Models\Diploma;
use App\Models\Module;
use App\Models\Topic;
use App\Models\Author;
use App\Models\AcademicArea;

// Importar las policies
use App\Policies\MaterialPolicy;
use App\Policies\CoursePolicy;
use App\Policies\DiplomaPolicy;
use App\Policies\ModulePolicy;
use App\Policies\TopicPolicy;
use App\Policies\AuthorPolicy;
use App\Policies\AcademicAreaPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Material::class => MaterialPolicy::class,
        Course::class => CoursePolicy::class,
        Diploma::class => DiplomaPolicy::class,
        Module::class => ModulePolicy::class,
        Topic::class => TopicPolicy::class,
        Author::class => AuthorPolicy::class,
        AcademicArea::class => AcademicAreaPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
        
        // Opcional: Definir un gate para admin
        Gate::define('admin', function ($user) {
            return $user->isAdmin();
        });
    }
}
