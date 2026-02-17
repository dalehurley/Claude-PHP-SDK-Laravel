<?php

declare(strict_types=1);

namespace ClaudePhp\Laravel\Tests\Unit;

use ClaudePhp\ClaudePhp;
use ClaudePhp\Laravel\Facades\Claude;
use ClaudePhp\Laravel\Tests\TestCase;
use ClaudePhp\Resources\Beta\Beta;
use ClaudePhp\Resources\Messages\Messages;
use ClaudePhp\Resources\Models;

class FacadeTest extends TestCase
{
    public function test_facade_resolves_to_claude_php(): void
    {
        $this->assertInstanceOf(ClaudePhp::class, Claude::getFacadeRoot());
    }

    public function test_facade_can_access_messages_resource(): void
    {
        $messages = Claude::messages();

        $this->assertInstanceOf(Messages::class, $messages);
    }

    public function test_facade_can_access_models_resource(): void
    {
        $models = Claude::models();

        $this->assertInstanceOf(Models::class, $models);
    }

    public function test_facade_returns_api_key(): void
    {
        $this->assertSame('test-api-key', Claude::getApiKey());
    }

    public function test_facade_returns_base_url(): void
    {
        $this->assertSame('https://api.anthropic.com/v1', Claude::getBaseUrl());
    }

    public function test_facade_returns_timeout(): void
    {
        $this->assertSame(30.0, Claude::getTimeout());
    }

    public function test_facade_returns_max_retries(): void
    {
        $this->assertSame(2, Claude::getMaxRetries());
    }

    public function test_facade_can_access_beta_resource(): void
    {
        $beta = Claude::beta();

        $this->assertInstanceOf(Beta::class, $beta);
    }
}
