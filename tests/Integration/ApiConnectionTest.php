<?php

declare(strict_types=1);

namespace ClaudePhp\Laravel\Tests\Integration;

use ClaudePhp\ClaudePhp;
use ClaudePhp\Laravel\Facades\Claude;
use ClaudePhp\Laravel\Tests\TestCase;
use ClaudePhp\Types\Message;
use ClaudePhp\Types\ModelParam;
use PHPUnit\Framework\Attributes\Group;

/**
 * Integration tests that require a valid API key.
 */
#[Group('integration')]
class ApiConnectionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Skip if no real API key is available
        if (empty(env('ANTHROPIC_API_KEY')) || env('ANTHROPIC_API_KEY') === 'test-api-key') {
            $this->markTestSkipped('Integration tests require a valid ANTHROPIC_API_KEY');
        }
    }

    protected function defineEnvironment($app): void
    {
        // Use real API key from environment for integration tests
        $app['config']->set('claude.api_key', env('ANTHROPIC_API_KEY'));
    }

    public function test_can_connect_to_api_via_facade(): void
    {
        $response = Claude::messages()->create([
            'model'      => ModelParam::MODEL_CLAUDE_SONNET_4_5,
            'max_tokens' => 100,
            'messages'   => [
                ['role' => 'user', 'content' => 'Say "Hello from Laravel!" and nothing else.'],
            ],
        ]);

        $this->assertInstanceOf(Message::class, $response);
        $this->assertNotEmpty($response->content);
        $this->assertStringContainsStringIgnoringCase('Hello', $response->content[0]['text']);
    }

    public function test_can_connect_to_api_via_dependency_injection(): void
    {
        /** @var ClaudePhp $claude */
        $claude = $this->app->make(ClaudePhp::class);

        $response = $claude->messages()->create([
            'model'      => ModelParam::MODEL_CLAUDE_SONNET_4_5,
            'max_tokens' => 100,
            'messages'   => [
                ['role' => 'user', 'content' => 'Say "Hello from DI!" and nothing else.'],
            ],
        ]);

        $this->assertInstanceOf(Message::class, $response);
        $this->assertNotEmpty($response->content);
    }

    public function test_can_list_models(): void
    {
        $models = Claude::models()->list();

        $this->assertIsArray($models);
        $this->assertArrayHasKey('data', $models);
        $this->assertNotEmpty($models['data']);
    }

    public function test_adaptive_thinking_param_passes_through(): void
    {
        $response = Claude::messages()->create([
            'model'      => ModelParam::MODEL_CLAUDE_OPUS_4_6,
            'max_tokens' => 2048,
            'thinking'   => ['type' => 'adaptive'],
            'messages'   => [
                ['role' => 'user', 'content' => 'What is 2+2? Be brief.'],
            ],
        ]);

        $this->assertInstanceOf(Message::class, $response);
        $this->assertNotEmpty($response->content);
    }
}
