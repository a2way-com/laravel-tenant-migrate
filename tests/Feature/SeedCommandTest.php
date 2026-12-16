<?php

namespace A2Way\LaravelTenantMigrate\Tests\Feature;

use A2Way\LaravelTenantMigrate\Tests\Fixtures\WidgetSeeder;
use A2Way\LaravelTenantMigrate\Tests\TestCase;

class SeedCommandTest extends TestCase
{
    public function test_it_seeds_the_tenant_database(): void
    {
        $tenant = $this->createTenantDatabase();

        $this->artisan('migrate:tenant', [
            'connection' => 'testing',
            'database' => $tenant,
        ])->assertSuccessful();

        $this->artisan('db:tenant:seed', [
            'connection' => 'testing',
            'database' => $tenant,
            '--class' => WidgetSeeder::class,
        ])->assertSuccessful();

        $this->assertSame(1, $this->connection()->table('widgets')->count());
        $this->assertSame('seeded widget', $this->connection()->table('widgets')->value('name'));
    }
}
