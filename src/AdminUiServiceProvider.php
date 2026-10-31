<?php

namespace Avent7\AdminUi;

use Avent7\AdminUi\Console\InstallCommand;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AdminUiServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/admin-ui.php', 'admin-ui');

        $this->app->singleton('admin-ui', function () {
            return new AdminUiManager();
        });
    }

    public function boot()
    {
        $root = __DIR__ . '/..';

        // Layout e partials: view('admin-ui::layouts.app') / @extends('admin-ui::layouts.app')
        $this->loadViewsFrom($root . '/resources/views', 'admin-ui');

        // Componentes <x-ui.*>: entram como local de fallback do view finder, então
        // components/ui/btn.blade.php do próprio projeto sempre tem prioridade (override).
        $this->app['view']->addLocation($root . '/resources/shared');

        // Textos em português são a chave; o JSON traz o inglês.
        $this->loadJsonTranslationsFrom($root . '/resources/lang');

        if (config('admin-ui.paginator')) {
            Paginator::defaultView('admin-ui::pagination');
            Paginator::defaultSimpleView('admin-ui::pagination');
        }

        if ($this->app->runningInConsole()) {
            $this->commands([InstallCommand::class]);

            $this->publishes([$root . '/config/admin-ui.php' => config_path('admin-ui.php')], 'admin-ui-config');
            $this->publishes([$root . '/dist' => public_path('vendor/admin-ui')], 'admin-ui-assets');
            $this->publishes([$root . '/resources/css/admin-ui.css' => resource_path('css/admin-ui.css')], 'admin-ui-css');
            $this->publishes([$root . '/resources/views' => resource_path('views/vendor/admin-ui')], 'admin-ui-views');
            $this->publishes([$root . '/resources/shared/components/ui' => resource_path('views/components/ui')], 'admin-ui-components');
        }
    }
}
