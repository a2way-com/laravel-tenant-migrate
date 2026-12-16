<?php

namespace A2Way\LaravelTenantMigrate\Commands;

class SeedCommand extends TenantCommand
{
    protected $signature = 'db:tenant:seed
        {connection : Connection name.}
        {database : Database name.}
        {--class= : Seeder class name.}';

    protected $description = 'Seed a tenant database.';

    public function handle(): int
    {
        $database = $this->argument('database');
        $className = $this->option('class');

        $this->useTenantDatabase();

        $this->info('Seeding tenant database "' . $database . '"...');

        return $this->call('db:seed', array_filter(['--class' => $className]));
    }
}
