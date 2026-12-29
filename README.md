# Laravel Core

Reusable Laravel components for authentication, customer management, and shared application functionality.

`gustavoulyssea/laravel-core` is a public Composer package designed to centralize common functionality shared across multiple Laravel applications.

The goal is to avoid code duplication, simplify maintenance, and provide a consistent foundation for new projects.

## License

This package is open-sourced software licensed under the [MIT license](LICENSE).

## Features

- **Authentication:** reusable authentication components.
- **Customers:** customer management functionality.
- **Shared Services:** reusable business logic and application services.
- **Middleware:** common middleware components.
- **Database Migrations:** centralized database structure.
- **Configuration:** customizable package configuration.
- **Routes:** reusable application routes.

## Requirements

- PHP 8.2+
- Laravel 12+
- Composer 2+

Check `composer.json` for the actual supported framework versions.

## Installation

Install the package:

```bash
composer require gustavo/laravel-core
```

Laravel automatically discovers the package ServiceProvider.

Install the development version:

```bash
composer require gustavo/laravel-core:@dev
```

Changes made directly to the package source code become immediately available to the consuming application.

## Configuration

Publish the package configuration:

```bash
php artisan vendor:publish --tag=core-config
```

The configuration will be available at:

```text
config/core.php
```

You can customize package behavior without modifying its source code.

## Database Migrations

Package migrations are loaded automatically by the ServiceProvider.

Run migrations using:

```bash
php artisan migrate
```

Review migration compatibility before installing the package in applications that already have equivalent database tables.

## Routes

Package routes are loaded through the ServiceProvider.

Routes can be organized by module:

- `routes/auth.php`
- `routes/customers.php`

Route prefixes, middleware and naming conventions should be configurable to avoid conflicts with consuming applications.

## Usage

The package exposes reusable functionality through its namespaces:

```php
use Gustavo\LaravelCore\Auth;
use Gustavo\LaravelCore\Customers;
```

Refer to the source code and module documentation for the available classes, services and APIs.

## Development

Clone the repository:

```bash
git clone https://github.com/YOUR_USERNAME/laravel-core.git
cd laravel-core
```

Install dependencies:

```bash
composer install
```

Run tests:

```bash
composer test
```

Changes should be tested against a Laravel application before being released.

## Versioning

The package follows semantic versioning.

| Version | Description |
|---|---|
| MAJOR | Breaking changes |
| MINOR | Backward-compatible features |
| PATCH | Backward-compatible bug fixes |

Create a release:

```bash
git tag 1.0.0
git push origin 1.0.0
```

Install a specific compatible version:

```bash
composer require gustavo/laravel-core:^1.0
```

Update the package:

```bash
composer update gustavo/laravel-core
```

## License

Proprietary. This package is intended for private use across authorized projects.

---

**Package:** `gustavo/laravel-core`  
**Type:** Composer Library  
**Framework:** Laravel  
**Repository:** Private Git Repository
