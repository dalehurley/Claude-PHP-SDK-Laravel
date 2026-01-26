<?php

declare(strict_types=1);

namespace ClaudePhp\Laravel\Facades;

use ClaudePhp\ClaudePhp;
use ClaudePhp\ClaudePhpAsyncProxy;
use ClaudePhp\Resources\Beta\Beta;
use ClaudePhp\Resources\Completions;
use ClaudePhp\Resources\Messages\Messages;
use ClaudePhp\Resources\Models;
use Illuminate\Support\Facades\Facade;

/**
 * Claude Facade for Laravel.
 *
 * @method static Messages messages() Get the Messages resource
 * @method static Models models() Get the Models resource
 * @method static Completions completions() Get the Completions resource
 * @method static Beta beta() Get the Beta resource wrapper
 * @method static ClaudePhpAsyncProxy async() Get an async proxy for async operations
 * @method static string getApiKey() Get the API key
 * @method static string getBaseUrl() Get the base URL
 * @method static float getTimeout() Get the request timeout
 * @method static int getMaxRetries() Get the maximum number of retries
 * @method static array<string, string> getCustomHeaders() Get custom headers
 *
 * @see ClaudePhp
 */
class Claude extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return ClaudePhp::class;
    }
}
