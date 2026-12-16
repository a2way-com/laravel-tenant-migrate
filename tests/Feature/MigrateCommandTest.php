<?php

namespace A2Way\LaravelTenantMigrate\Tests\Feature;

use A2Way\LaravelTenantMigrate\Tests\TestCase;

class MigrateCommandTest extends TestCase
{
    public function test_it_migrates_the_tenant_database_only(): void
    {
        $tenant = $this->createTenantDatabase();

        $this->artisan('migrate:tenant', [
            'connection' => 'testing',
            'database' => $tenant,
        ])->assertSuccessful();

        $this->assertContains('widgets', $this->sqliteTables($tenant));
        $this->assertContains('migrations', $this->sqliteTables($tenant));
        $this->assertNotContains('widgets', $this->sqliteTables($this->mainDatabase));

        $this->assertSame($tenant, $this->app['config']->get('database.connections.testing.database'));
        $this->assertSame('testing', $this->app['db']->getDefaultConnection());
        $this->assertSame(1, $this->connection()->table('migrations')->count());
    }

    public function test_it_migrates_only_the_given_path(): void
    {
        $tenant = $this->createTenantDatabase();

        $this->writeMigration('tenant-migrations', 'gadgets');
        $this->app->setBasePath($this->workDirectory);

        $this->artisan('migrate:tenant', [
            'connection' => 'testing',
            'database' => $tenant,
            '--path' => 'tenant-migrations',
        ])->assertSuccessful();

        $tables = $this->sqliteTables($tenant);

        $this->assertContains('gadgets', $tables);
        $this->assertNotContains('widgets', $tables);
    }

    public function test_it_migrates_multiple_given_paths(): void
    {
        $tenant = $this->createTenantDatabase();

        $this->writeMigration('first-migrations', 'gadgets');
        $this->writeMigration('second-migrations', 'gizmos');
        $this->app->setBasePath($this->workDirectory);

        $this->artisan('migrate:tenant', [
            'connection' => 'testing',
            'database' => $tenant,
            '--path' => ['first-migrations', 'second-migrations'],
        ])->assertSuccessful();

        $tables = $this->sqliteTables($tenant);

        $this->assertContains('gadgets', $tables);
        $this->assertContains('gizmos', $tables);
        $this->assertNotContains('widgets', $tables);
    }
}
