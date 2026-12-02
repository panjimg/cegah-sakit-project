<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Disease;
use App\Models\PreventionStep;
use App\Models\Quiz;
use App\Models\User;
use App\Policies\AdminContentPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Article::class => AdminContentPolicy::class,
        Category::class => AdminContentPolicy::class,
        Disease::class => AdminContentPolicy::class,
        PreventionStep::class => AdminContentPolicy::class,
        Quiz::class => AdminContentPolicy::class,
        User::class => UserPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

    }
}
