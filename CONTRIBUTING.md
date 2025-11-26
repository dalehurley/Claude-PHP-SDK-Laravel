# Contributing

Thank you for considering contributing to the Claude PHP SDK Laravel package!

## Development Setup

1. Clone the repository:
```bash
git clone https://github.com/claude-php/Claude-PHP-SDK-Laravel.git
cd Claude-PHP-SDK-Laravel
```

2. Install dependencies:
```bash
composer install
```

3. Run tests:
```bash
composer test
```

## Code Style

This project follows PSR-12 coding standards. Please ensure your code is properly formatted:

```bash
composer format
```

## Running Tests

```bash
# Run all tests
composer test

# Run with coverage
./vendor/bin/phpunit --coverage-html coverage
```

## Static Analysis

```bash
composer stan
```

## Pull Request Process

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Make your changes
4. Run tests and ensure they pass
5. Commit your changes (`git commit -m 'Add amazing feature'`)
6. Push to the branch (`git push origin feature/amazing-feature`)
7. Open a Pull Request

## Code of Conduct

Please be respectful and professional in all interactions.

