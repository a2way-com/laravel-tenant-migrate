<?php

namespace A2Way\LaravelTenantMigrate\Tests\Feature;

use A2Way\LaravelTenantMigrate\Tests\TestCase;

class InstallCommandTest extends TestCase
{
    public function test_it_creates_the_migration_table_on_the_tenant_database(): void
    {
        $tenant = $this->createTenantDatabase();

        $this->artisan('migrate:tenant:install', [
            'connection' => 'testing',
            'database' => $tenant,
        ])->assertSuccessful();

        $this->assertTrue($this->connection()->getSchemaBuilder()->hasTable('migrations'));
        $this->assertSame($tenant, $this->app['config']->get('database.connections.testing.database'));
        $this->assertSame('testing', $this->app['db']->getDefaultConnection());
        $this->assertNotContains('migrations', $this->sqliteTables($this->mainDatabase));
    }

    public function test_it_is_idempotent_when_the_migration_table_already_exists(): void
    {
        $tenant = $this->createTenantDatabase();

        $this->artisan('migrate:tenant:install', [
            'connection' => 'testing',
            'database' => $tenant,
        ])->assertSuccessful();

        $this->artisan('migrate:tenant:install', [
            'connection' => 'testing',
            'database' => $tenant,
        ])
            ->expectsOutputToContain('already exists')
            ->assertSuccessful();
    }
}
