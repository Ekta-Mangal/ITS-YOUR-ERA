<?php

namespace App\Providers;

use App\Helpers\Profiler\DbLogger;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind the database logger
        $this->app->scoped(DbLogger::class, function ($app) {
            return new DbLogger;
        });

        // Register the Telescope service provider.
        if ($this->app->environment('local') && env('TELESCOPE_ENABLED', false) && class_exists('\\Laravel\\Telescope\\TelescopeServiceProvider')) {
            // $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        if ($this->app->environment('local')) {
            Mail::alwaysTo(env('DEV_EMAIL', 'dev@test.com'));
        }

        $this->configureDb();
        $this->configureModels();
    }

    /**
     * Configure the database
     */
    private function configureDb(): void
    {
        $patterns = ['livewire/*', 'pulse', 'pulse/*', 'telescope/*'];
        if (env('LOG_SQL', false) && ! app()->runningInConsole() && ! request()->is($patterns)) {
            (new DbLogger)->record('telescope_', 'pulse_');
        }

        DB::prohibitDestructiveCommands(app()->isProduction()); // Prohibit destructive commands in production
    }

    /**
     * Configure the models.
     */
    private function configureModels(): void
    {
        Model::shouldBeStrict(! app()->isProduction());
        Model::unguard();

        Model::handleLazyLoadingViolationUsing(function (Model $model, string $relation) {
            $class = $model::class;
            throw new Exception("Attempted to lazy load [{$relation}] on model [{$class}].");
        });
    }
}
