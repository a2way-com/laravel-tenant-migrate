<?php

namespace A2Way\LaravelTenantMigrate\Commands;

use Illuminate\Database\Migrations\MigrationRepositoryInterface;

class InstallCommand extends TenantCommand
{
    protected $signature = 'migrate:tenant:install
        {connection : Connection name.}
        {database : Database name.}';

    protected $description = 'Create the migration repository on a tenant database.';

    public function handle(): int
    {
        $database = $this->argument('database');

        $this->useTenantDatabase();

        /** @var MigrationRepositoryInterface $repository */
        $repository = $this->laravel['migration.repository'];

        if ($repository->repositoryExists()) {
            $this->info('Migration table already exists on tenant database "' . $database . '".');

            return self::SUCCESS;
        }

        $this->info('Creating migration table on tenant database "' . $database . '"...');

        return $this->call('migrate:install');
    }
}
