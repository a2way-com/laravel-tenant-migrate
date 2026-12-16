<?php

namespace A2Way\LaravelTenantMigrate\Tests\Fixtures;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WidgetSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('widgets')->insert(['name' => 'seeded widget']);
    }
}
