<?php

namespace A2Way\LaravelTenantMigrate\Commands;

class MigrateCommand extends TenantCommand
{
    protected $signature = 'migrate:tenant
        {connection : Connection name.}
        {database : Database name.}
        {--path=* : The path(s) to the migrations files to be executed}';

    protected $description = 'Run the migrations on a tenant database.';

    public function handle(): int
    {
        $database = $this->argument('database');

        $this->useTenantDatabase();

        $this->info('Migrating tenant database "' . $database . '"...');

        $options = [];

        if ($this->option('path')) {
            $options['--path'] = $this->option('path');
        }

        return $this->call('migrate', $options);
    }
}
