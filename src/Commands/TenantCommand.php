<?php

namespace A2Way\LaravelTenantMigrate\Commands;

use A2Way\LaravelTenantMigrate\Helpers\DbHelper;
use Illuminate\Console\Command;

abstract class TenantCommand extends Command
{
    public function __construct(protected readonly DbHelper $dbHelper)
    {
        parent::__construct();
    }

    /**
     * Switch the configured connection to the tenant database and use it.
     */
    protected function useTenantDatabase(): void
    {
        $this->dbHelper->changeConnectionDbAndSetAsDefault(
            $this->argument('connection'),
            $this->argument('database'),
        );
    }
}
