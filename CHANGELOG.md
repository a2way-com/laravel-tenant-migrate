# Changelog

## [Unreleased](https://github.com/a2way-com/laravel-tenant-migrate/compare/v2.1.0...dev)

## [v2.1.0](https://github.com/a2way-com/laravel-tenant-migrate/compare/v2.0.0...v2.1.0) - 2026-12-16

### Added

- `migrate:tenant` supports Laravel's repeatable `--path` option.

## [v2.0.0](https://github.com/a2way-com/laravel-tenant-migrate/compare/v1.11.0...v2.0.0) - 2026-12-16

### Added

- PHPUnit test suite (Orchestra Testbench) covering every command.
- GitHub Actions workflow running the tests on PHP 8.2 to 8.5 and checking code style.
- Tenant database discovery for PostgreSQL and SQLite in `migrate:tenant:all`.
- `migrate:tenant:all` reports a warning when no database matches the prefix.

### Changed

- Requires PHP 8.2 or newer and Laravel 11, 12 or 13.
- Modernized the code for current Laravel APIs, including command return codes.
- Replaced the Laravel 6 development skeleton and its Docker setup with a test-based development environment.
- Rewrote `README.md` for the current installation and usage.
- Moved the PHP-CS-Fixer configuration to `.php-cs-fixer.dist.php`.

### Fixed

- `db:tenant:seed --class` accepted no value, so a seeder class could not be passed.
- `migrate:tenant:install` no longer fails when the migration table already exists.
