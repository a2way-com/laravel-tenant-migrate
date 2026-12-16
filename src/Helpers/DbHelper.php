<?php

namespace A2Way\LaravelTenantMigrate\Helpers;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Database\DatabaseManager;

class DbHelper
{
    public function __construct(
        private readonly DatabaseManager $db,
        private readonly Config $config,
    ) {
    }

    /**
     * Point a connection at another database and make it the default one.
     */
    public function changeConnectionDbAndSetAsDefault(string $connectionName, string $databaseName): void
    {
        $this->db->purge($connectionName);

        $this->config->set('database.connections.' . $connectionName . '.database', $databaseName);

        $this->db->reconnect($connectionName);
        $this->db->setDefaultConnection($connectionName);
    }
}
