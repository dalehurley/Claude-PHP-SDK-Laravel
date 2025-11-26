<?php

declare(strict_types=1);

namespace ClaudePhp\Laravel\Tests\Unit;

use ClaudePhp\ClaudePhp;
use ClaudePhp\Laravel\Tests\TestCase;

class ServiceProviderTest extends TestCase
{
    public function test_registers_claude_php_singleton(): void
    {
        $this->assertTrue($this->app->bound(ClaudePhp::class));
    }

    public function test_resolves_same_instance(): void
    {
        $instance1 = $this->app->make(ClaudePhp::class);
        $instance2 = $this->app->make(ClaudePhp::class);

        $this->assertSame($instance1, $instance2);
    }

    public function test_resolves_via_alias(): void
    {
        $instance = $this->app->make('claude');

        $this->assertInstanceOf(ClaudePhp::class, $instance);
    }

    public function test_uses_configuration_values(): void
    {
        $this->app['config']->set('claude.api_key', 'custom-api-key');
        $this->app['config']->set('claude.base_url', 'https://custom.api.com/v1');
        $this->app['config']->set('claude.timeout', 60.0);
        $this->app['config']->set('claude.max_retries', 5);
        $this->app['config']->set('claude.headers', ['X-Custom' => 'header']);

        // Clear the singleton to force re-resolution with new config
        $this->app->forgetInstance(ClaudePhp::class);

        /** @var ClaudePhp $claude */
        $claude = $this->app->make(ClaudePhp::class);

        $this->assertSame('custom-api-key', $claude->getApiKey());
        $this->assertSame('https://custom.api.com/v1', $claude->getBaseUrl());
        $this->assertSame(60.0, $claude->getTimeout());
        $this->assertSame(5, $claude->getMaxRetries());
        $this->assertArrayHasKey('X-Custom', $claude->getCustomHeaders());
    }

    public function test_provides_correct_services(): void
    {
        $provider = $this->app->getProvider(\ClaudePhp\Laravel\ClaudeServiceProvider::class);

        $this->assertContains(ClaudePhp::class, $provider->provides());
        $this->assertContains('claude', $provider->provides());
    }
}
