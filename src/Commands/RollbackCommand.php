<?php

namespace A2Way\LaravelTenantMigrate\Commands;

class RollbackCommand extends TenantCommand
{
    protected $signature = 'migrate:tenant:rollback
        {connection : Connection name.}
        {database : Database name.}';

    protected $description = 'Roll back the last migration batch on a tenant database.';

    public function handle(): int
    {
        $database = $this->argument('database');

        $this->useTenantDatabase();

        $this->info('Rolling back tenant database "' . $database . '"...');

        return $this->call('migrate:rollback');
    }
}
