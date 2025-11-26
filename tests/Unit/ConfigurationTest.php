<?php

declare(strict_types=1);

namespace ClaudePhp\Laravel\Tests\Unit;

use ClaudePhp\Laravel\Tests\TestCase;

class ConfigurationTest extends TestCase
{
    public function test_config_has_required_keys(): void
    {
        $config = $this->app['config']['claude'];

        $this->assertArrayHasKey('api_key', $config);
        $this->assertArrayHasKey('base_url', $config);
        $this->assertArrayHasKey('timeout', $config);
        $this->assertArrayHasKey('max_retries', $config);
        $this->assertArrayHasKey('headers', $config);
    }

    public function test_default_base_url(): void
    {
        $this->assertSame(
            'https://api.anthropic.com/v1',
            $this->app['config']['claude.base_url'],
        );
    }

    public function test_default_timeout(): void
    {
        $this->assertSame(30.0, $this->app['config']['claude.timeout']);
    }

    public function test_default_max_retries(): void
    {
        $this->assertSame(2, $this->app['config']['claude.max_retries']);
    }

    public function test_default_headers_is_empty_array(): void
    {
        $this->assertSame([], $this->app['config']['claude.headers']);
    }
}
