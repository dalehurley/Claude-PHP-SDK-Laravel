<?php

declare(strict_types=1);

namespace ClaudePhp\Laravel;

use ClaudePhp\ClaudePhp;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class ClaudeServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/claude.php',
            'claude',
        );

        $this->app->singleton(ClaudePhp::class, function (Application $app): ClaudePhp {
            /** @var \Illuminate\Config\Repository $config */
            $config = $app->make('config');

            /** @var string|null $apiKey */
            $apiKey = $config->get('claude.api_key');

            /** @var string $baseUrl */
            $baseUrl = $config->get('claude.base_url', 'https://api.anthropic.com/v1');

            /** @var float $timeout */
            $timeout = $config->get('claude.timeout', 30.0);

            /** @var int $maxRetries */
            $maxRetries = $config->get('claude.max_retries', 2);

            /** @var array<string, string> $headers */
            $headers = $config->get('claude.headers', []);

            return new ClaudePhp(
                apiKey: $apiKey,
                baseUrl: $baseUrl,
                timeout: $timeout,
                maxRetries: $maxRetries,
                customHeaders: $headers,
            );
        });

        $this->app->alias(ClaudePhp::class, 'claude');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/claude.php' => config_path('claude.php'),
            ], 'claude-config');
        }
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array<int, string>
     */
    public function provides(): array
    {
        return [
            ClaudePhp::class,
            'claude',
        ];
    }
}
