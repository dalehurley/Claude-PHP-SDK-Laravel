# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.1] - 2025-11-26

### Changed

- Updated `claude-php/claude-php-sdk` dependency to `^0.5.1|^1.0`
- Improved PHP-CS-Fixer configuration with comprehensive rules
- Enhanced PHPStan configuration to include tests directory with proper ignore patterns

### Fixed

- Fixed integration test `test_can_list_models()` to use array access instead of object access
- Fixed composer scripts to use proper config file references

## [1.0.0] - 2025-11-26

### Added

- **Service Provider** - Auto-registered `ClaudeServiceProvider` for seamless Laravel integration
- **Facade** - `Claude` facade for clean, expressive API access
- **Configuration** - Publishable config file with environment variable support
  - `ANTHROPIC_API_KEY` - API key configuration
  - `ANTHROPIC_BASE_URL` - Custom endpoint support
  - `ANTHROPIC_TIMEOUT` - Request timeout configuration
  - `ANTHROPIC_MAX_RETRIES` - Retry configuration
  - Custom headers support
- **Dependency Injection** - Full support for injecting `ClaudePhp` into controllers, jobs, and services
- **Laravel 11 & 12 Support** - Compatible with the latest Laravel versions
- **PHP 8.2+ Support** - Built for modern PHP

### Features Inherited from Claude PHP SDK

- Messages API with streaming support
- Tool use (function calling)
- Extended thinking (deep reasoning)
- Vision (image analysis)
- PDF document processing
- Prompt caching
- Async operations
- Beta features (message batches)
- Web search integration

### Documentation

- Comprehensive README with usage examples
- Agentic Laravel patterns (ReAct, multi-tool agents, frameworks)
- Laravel-specific patterns (Jobs, Commands, Services)
- Testing guide with mocking examples
- Error handling best practices

## [Unreleased]

### Planned

- Laravel Livewire integration helpers
- Blade components for streaming responses
- Rate limiting middleware
- Usage tracking and analytics
- Queue-based batch processing helpers

---

For the full list of changes in the underlying SDK, see the [Claude PHP SDK Changelog](https://github.com/claude-php/Claude-PHP-SDK/blob/main/CHANGELOG.md).

