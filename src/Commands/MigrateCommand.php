<?php

namespace A2Way\LaravelTenantMigrate\Commands;

class MigrateCommand extends TenantCommand
{
    protected $signature = 'migrate:tenant
        {connection : Connection name.}
        {database : Database name.}';

    protected $description = 'Run the migrations on a tenant database.';

    public function handle(): int
    {
        $database = $this->argument('database');

        $this->useTenantDatabase();

        $this->info('Migrating tenant database "' . $database . '"...');

        return $this->call('migrate');
    }
}
