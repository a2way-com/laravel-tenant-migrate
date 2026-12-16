<?php

namespace A2Way\LaravelTenantMigrate\Tests\Feature;

use A2Way\LaravelTenantMigrate\Tests\TestCase;

class MigrateAllCommandTest extends TestCase
{
    public function test_it_migrates_every_database_with_the_prefix(): void
    {
        $first = $this->createTenantDatabase('tenant_a.sqlite');
        $second = $this->createTenantDatabase('tenant_b.sqlite');
        $other = $this->createTenantDatabase('other_c.sqlite');

        $this->artisan('migrate:tenant:all', [
            'connection' => 'testing',
            'database-prefix' => 'tenant_',
        ])->assertSuccessful();

        $this->assertContains('widgets', $this->sqliteTables($first));
        $this->assertContains('widgets', $this->sqliteTables($second));
        $this->assertNotContains('widgets', $this->sqliteTables($other));
        $this->assertNotContains('widgets', $this->sqliteTables($this->mainDatabase));
    }

    public function test_it_warns_when_no_database_matches_the_prefix(): void
    {
        $this->artisan('migrate:tenant:all', [
            'connection' => 'testing',
            'database-prefix' => 'missing_',
        ])
            ->expectsOutputToContain('No tenant databases found')
            ->assertSuccessful();
    }
}
