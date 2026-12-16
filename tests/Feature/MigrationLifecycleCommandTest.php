<?php

namespace A2Way\LaravelTenantMigrate\Tests\Feature;

use A2Way\LaravelTenantMigrate\Tests\TestCase;

class MigrationLifecycleCommandTest extends TestCase
{
    public function test_refresh_rebuilds_the_tenant_database(): void
    {
        $tenant = $this->createTenantDatabase();

        $this->migrateTenant($tenant);
        $this->connection()->table('widgets')->insert(['name' => 'stale']);

        $this->artisan('migrate:tenant:refresh', [
            'connection' => 'testing',
            'database' => $tenant,
        ])->assertSuccessful();

        $this->assertContains('widgets', $this->sqliteTables($tenant));
        $this->assertSame(0, $this->connection()->table('widgets')->count());
    }

    public function test_rollback_undoes_the_last_batch(): void
    {
        $tenant = $this->createTenantDatabase();

        $this->migrateTenant($tenant);

        $this->artisan('migrate:tenant:rollback', [
            'connection' => 'testing',
            'database' => $tenant,
        ])->assertSuccessful();

        $this->assertNotContains('widgets', $this->sqliteTables($tenant));
    }

    public function test_reset_undoes_every_migration(): void
    {
        $tenant = $this->createTenantDatabase();

        $this->migrateTenant($tenant);

        $this->artisan('migrate:tenant:reset', [
            'connection' => 'testing',
            'database' => $tenant,
        ])->assertSuccessful();

        $this->assertNotContains('widgets', $this->sqliteTables($tenant));
    }

    private function migrateTenant(string $tenant): void
    {
        $this->artisan('migrate:tenant', [
            'connection' => 'testing',
            'database' => $tenant,
        ])->assertSuccessful();
    }
}
