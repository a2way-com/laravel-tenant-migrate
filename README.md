# A2Way Laravel Tenant Migrate

A2Way Laravel Tenant Migrate is a Laravel package that runs migrations, rollbacks, refreshes and seeds against tenant databases that live on separate connections, without editing database configuration files.

This is especially useful for SaaS applications that keep each tenant's data in its own database. Migrating databases like that by hand is painful, because the database configuration has to be switched for every tenant. This package does the switching for you.

## Requirements

- PHP 8.2 or newer
- Laravel 11, 12 or 13

## Installing

```
composer require a2way/laravel-tenant-migrate
```

Laravel 11 and newer discover the service provider automatically. If your application has package discovery disabled, or you are on an older setup, add the provider manually:

```php
A2Way\LaravelTenantMigrate\A2WayLaravelTenantMigrateServiceProvider::class,
```

On Laravel 11+, that goes in `bootstrap/providers.php`; on older versions, in the `providers` array of `config/app.php`.

## Commands

| Command | Description |
| --- | --- |
| `migrate:tenant [connection] [database] [--path=*]` | Run the migrations on a tenant database. |
| `migrate:tenant:all [connection] [database-prefix]` | Run the migrations on every database whose name starts with the prefix. |
| `migrate:tenant:install [connection] [database]` | Create the `migrations` table on a tenant database. |
| `migrate:tenant:refresh [connection] [database]` | Reset and re-run the migrations. |
| `migrate:tenant:reset [connection] [database]` | Roll back all migrations. |
| `migrate:tenant:rollback [connection] [database]` | Roll back the last migration batch. |
| `db:tenant:seed [connection] [database] [--class=]` | Seed a tenant database. |

Each command except `migrate:tenant:all` performs the task of its cousin command (the one with the similar name) but on the tenant database, reached through the given connection.

`migrate:tenant:all` discovers tenant databases by prefix:

- MySQL/MariaDB: databases from `SHOW DATABASES`.
- PostgreSQL: databases from `pg_database`.
- SQLite: sibling database files whose names start with the prefix.

## Usage

Define one connection whose credentials can reach every tenant database, for example in `config/database.php`:

```php
'tenant' => [
    'driver' => 'mysql',
    'host' => env('TENANT_DB_HOST', '127.0.0.1'),
    'port' => env('TENANT_DB_PORT', '3306'),
    'database' => env('TENANT_DB_DATABASE', 'tenant_base'),
    'username' => env('TENANT_DB_USERNAME', 'root'),
    'password' => env('TENANT_DB_PASSWORD', ''),
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
],
```

Only the database name is changed at runtime; host, credentials and the rest of the connection configuration are reused.

Then migrate a single tenant:

```
php artisan migrate:tenant tenant tnt_acme
```

Or every tenant database whose name starts with `tnt_`:

```
php artisan migrate:tenant:all tenant tnt_
```

The target database must already exist. For SQLite, that means the database file must exist too.

## Development

The test suite runs against SQLite tenant databases, so no database server is needed.

```
composer install
composer test
```

Code style is checked with PHP-CS-Fixer:

```
composer fix-style
```

With Docker:

```
docker compose up --build
```

## Financial Support

Consider financially supporting this project at [https://www.patreon.com/budhajeewa](https://www.patreon.com/budhajeewa).
