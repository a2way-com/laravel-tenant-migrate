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
}
