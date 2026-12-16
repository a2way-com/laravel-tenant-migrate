<?php

namespace A2Way\LaravelTenantMigrate\Commands;

use A2Way\LaravelTenantMigrate\Helpers\DbHelper;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseManager;
use RuntimeException;

class MigrateAllCommand extends TenantCommand
{
    protected $signature = 'migrate:tenant:all
        {connection : Connection name.}
        {database-prefix : Database prefix.}';

    protected $description = 'Run the migrations on every tenant database matching a prefix.';

    public function __construct(
        DbHelper $dbHelper,
        private readonly DatabaseManager $db,
    ) {
        parent::__construct($dbHelper);
    }

    public function handle(): int
    {
        $connectionName = $this->argument('connection');
        $databasePrefix = $this->argument('database-prefix');

        $tenantDatabases = $this->getTenantDatabaseNames($connectionName, $databasePrefix);

        if ($tenantDatabases === []) {
            $this->warn('No tenant databases found with prefix "' . $databasePrefix . '".');

            return self::SUCCESS;
        }

        $exitCode = self::SUCCESS;

        foreach ($tenantDatabases as $tenantDatabase) {
            $this->info('Tenant database "' . $tenantDatabase . '":');

            if ($this->call('migrate:tenant:install', [
                'connection' => $connectionName,
                'database' => $tenantDatabase,
            ]) !== self::SUCCESS) {
                $exitCode = self::FAILURE;

                continue;
            }

            if ($this->call('migrate:tenant', [
                'connection' => $connectionName,
                'database' => $tenantDatabase,
            ]) !== self::SUCCESS) {
                $exitCode = self::FAILURE;
            }

            $this->newLine();
        }

        return $exitCode;
    }

    /**
     * @return string[]
     */
    private function getTenantDatabaseNames(string $connectionName, string $prefix): array
    {
        $connection = $this->db->connection($connectionName);

        return match ($connection->getDriverName()) {
            'mysql', 'mariadb' => $this->listByQuery($connection, 'SHOW DATABASES', $prefix),
            'pgsql' => $this->listByQuery(
                $connection,
                'SELECT datname FROM pg_database WHERE datistemplate = false',
                $prefix,
            ),
            'sqlite' => $this->listSqliteDatabases($connection, $prefix),
            default => throw new RuntimeException(
                'Listing tenant databases is not supported for the "'
                . $connection->getDriverName() . '" driver.',
            ),
        };
    }

    /**
     * @return string[]
     */
    private function listByQuery(Connection $connection, string $query, string $prefix): array
    {
        $databases = array_map(
            fn (object $row): string => (string) array_values((array) $row)[0],
            $connection->select($query),
        );

        return array_values(array_filter(
            $databases,
            fn (string $database): bool => str_starts_with($database, $prefix),
        ));
    }

    /**
     * SQLite has one database per file, so tenant databases are sibling files.
     *
     * @return string[]
     */
    private function listSqliteDatabases(Connection $connection, string $prefix): array
    {
        $database = (string) $connection->getConfig('database');

        if ($database === '' || $database === ':memory:' || str_starts_with($database, 'file:')) {
            return [];
        }

        $files = glob(dirname($database) . '/' . $prefix . '*') ?: [];

        return array_values(array_filter(
            $files,
            fn (string $file): bool => is_file($file) && $file !== $database,
        ));
    }
}
