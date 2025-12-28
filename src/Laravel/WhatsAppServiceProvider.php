<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Laravel;

use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;
use CloudApi\WhatsApp\WhatsApp;

class WhatsAppServiceProvider extends ServiceProvider implements DeferrableProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/whatsapp.php',
            'whatsapp'
        );

        // Register as singleton but defer instantiation until actually needed
        $this->app->singleton(WhatsApp::class, function ($app) {
            $config = $app['config']['whatsapp'];

            // Add logger from Laravel
            $config['logger'] = $app['log'];

            return new WhatsApp($config);
        });

        $this->app->alias(WhatsApp::class, 'whatsapp');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/whatsapp.php' => config_path('whatsapp.php'),
            ], 'whatsapp-config');

            $this->commands([
                Commands\WebhookSetupCommand::class,
                Commands\TemplateListCommand::class,
                Commands\SendTestMessageCommand::class,
            ]);
        }

        // Register routes for webhook if enabled
        if (config('whatsapp.webhook.register_routes', true)) {
            $this->loadRoutesFrom(__DIR__ . '/routes/webhook.php');
        }
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [
            WhatsApp::class,
            'whatsapp',
        ];
    }
}
