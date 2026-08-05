<?php

namespace Modules\Delivery\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Factory;


class DeliveryServiceProvider extends ServiceProvider
{
    /**
     * Boot the application events.
     *
     * @return void
     */
    public function boot()
    {
        $this->register();
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        // $this->registerFactories();
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
        $this->app->booted(function () {
            $schedule = $this->app->make(Schedule::class);
            $schedule->command('Delivery_penalties:process')->everyMinute();
        });
        app('arrilot.widget-namespaces')->registerNamespace('Delivery', '\Modules\Delivery\Widgets');

    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
        $this->commands([
            \Modules\Delivery\Console\ProcessPenalties::class,
            \Modules\Delivery\Console\FixSchedules::class,
        ]);
    }

    /**
     * Register config.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->publishes([
            __DIR__.'/../Config/config.php' => config_path('Delivery.php'),
        ], 'config');
        $this->mergeConfigFrom(
            __DIR__.'/../Config/config.php', 'Delivery'
        );
        $this->mergeConfigFrom(
            __DIR__.'/../Config/widgets.php', 'Delivery.widgets'
        );
        $this->mergeConfigFrom(
            __DIR__.'/../Config/permissions.php', 'Delivery.permissions'
        );
        $this->mergeConfigFrom(
            __DIR__.'/../Config/menus.php', 'Delivery.menus'
        );
    }

    /**
     * Register views.
     *
     * @return void
     */
    public function registerViews()
    {
        $viewPath = resource_path('views/modules/Delivery');

        $sourcePath = __DIR__.'/../Resources/views';

        $this->publishes([
            $sourcePath => $viewPath
        ],'views');

        $this->loadViewsFrom(array_merge(array_map(function ($path) {
            return $path . '/modules/Delivery';
        }, \Config::get('view.paths')), [$sourcePath]), 'Delivery');
    }

    /**
     * Register translations.
     *
     * @return void
     */
    public function registerTranslations()
    {
        $langPath = resource_path('lang/modules/Delivery');

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, 'Delivery');
        } else {
            $this->loadTranslationsFrom(__DIR__ .'/../Resources/lang', 'Delivery');
        }
    }

    /**
     * Register an additional directory of factories.
     *
     * @return void
     */
    public function registerFactories()
    {
        if (! app()->environment('production')) {
            app(Factory::class)->load(__DIR__ . '/../Database/factories');
        }
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }
}
