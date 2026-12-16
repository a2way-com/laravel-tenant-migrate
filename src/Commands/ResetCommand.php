<?php

namespace A2Way\LaravelTenantMigrate\Commands;

class ResetCommand extends TenantCommand
{
    protected $signature = 'migrate:tenant:reset
        {connection : Connection name.}
        {database : Database name.}';

    protected $description = 'Roll back all migrations on a tenant database.';

    public function handle(): int
    {
        $database = $this->argument('database');

        $this->useTenantDatabase();

        $this->info('Resetting tenant database "' . $database . '"...');

        return $this->call('migrate:reset');
    }
}
