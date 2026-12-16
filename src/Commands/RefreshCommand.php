<?php

namespace A2Way\LaravelTenantMigrate\Commands;

class RefreshCommand extends TenantCommand
{
    protected $signature = 'migrate:tenant:refresh
        {connection : Connection name.}
        {database : Database name.}';

    protected $description = 'Reset and re-run the migrations on a tenant database.';

    public function handle(): int
    {
        $database = $this->argument('database');

        $this->useTenantDatabase();

        $this->info('Refreshing tenant database "' . $database . '"...');

        return $this->call('migrate:refresh');
    }
}
