<?php

namespace Bamilawal\AssessmentModule\Providers;

use Illuminate\Support\ServiceProvider;
use Bamilawal\AssessmentModule\Console\ActivateCommand;
use Illuminate\Support\Facades\Gate;

class AssessmentModuleServiceProvider extends ServiceProvider
{
    protected $policies = [
    \Bamilawal\AssessmentModule\Models\Assessment::class =>
        \Bamilawal\AssessmentModule\Policies\AssessmentPolicy::class,

    \Bamilawal\AssessmentModule\Models\AssessmentScore::class =>
        \Bamilawal\AssessmentModule\Policies\AssessmentScorePolicy::class,
    ];

    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/assessment-module.php',
            'assessment-module'
        );
    }

    public function boot(): void
    {
        foreach (config('assessment-module.permissions', []) as $ability => $roles) {
            Gate::define($ability, function ($user) use ($roles) {
                return method_exists($user, 'hasRole')
                    ? $user->hasRole($roles)
                    : false;
            });
        }
        // Load views for emails & notifications
        $this->loadViewsFrom(
            __DIR__ . '/../resources/views',
            'assessment-module'
        );

        if ($this->app->runningInConsole()) {

            // Publish config
            $this->publishes([
                __DIR__ . '/../config/assessment-module.php' =>
                    config_path('assessment-module.php'),
            ], 'assessment-module');

            // Publish views (optional override)
            $this->publishes([
                __DIR__ . '/../resources/views' =>
                    resource_path('views/vendor/assessment-module'),
            ], 'assessment-module');

            // Register artisan commands
            $this->commands([
                ActivateCommand::class,
            ]);
        }
    }
}
