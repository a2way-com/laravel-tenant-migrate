<?php

namespace A2Way\LaravelTenantMigrate\Tests;

use A2Way\LaravelTenantMigrate\A2WayLaravelTenantMigrateServiceProvider;
use Illuminate\Database\Connection;
use Illuminate\Filesystem\Filesystem;
use Orchestra\Testbench\TestCase as TestbenchTestCase;
use PDO;

abstract class TestCase extends TestbenchTestCase
{
    protected string $workDirectory;

    protected string $mainDatabase;

    protected function setUp(): void
    {
        $this->workDirectory = sys_get_temp_dir() . '/laravel-tenant-migrate-' . bin2hex(random_bytes(6));
        $this->mainDatabase = $this->workDirectory . '/main.sqlite';

        mkdir($this->workDirectory . '/migrations', 0777, true);
        touch($this->mainDatabase);

        file_put_contents(
            $this->workDirectory . '/migrations/2026_01_01_000000_create_widgets_table.php',
            $this->widgetsMigration(),
        );

        parent::setUp();

        $this->app->useDatabasePath($this->workDirectory);
    }

    protected function tearDown(): void
    {
        (new Filesystem())->deleteDirectory($this->workDirectory);

        parent::tearDown();
    }

    protected function getPackageProviders($app): array
    {
        return [
            A2WayLaravelTenantMigrateServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => $this->mainDatabase,
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);
    }

    protected function createTenantDatabase(string $name = 'tenant.sqlite'): string
    {
        $path = $this->workDirectory . '/' . $name;

        touch($path);

        return $path;
    }

    protected function connection(): Connection
    {
        return $this->app['db']->connection('testing');
    }

    /**
     * Read the table names straight from a SQLite file.
     *
     * @return string[]
     */
    protected function sqliteTables(string $path): array
    {
        $pdo = new PDO('sqlite:' . $path);

        return $pdo
            ->query("select name from sqlite_master where type = 'table'")
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Write a migration that creates the given table into a directory.
     */
    protected function writeMigration(string $directory, string $table): void
    {
        $path = $this->workDirectory . '/' . $directory;

        if (! is_dir($path)) {
            mkdir($path, 0777, true);
        }

        file_put_contents(
            $path . '/2026_01_02_000000_create_' . $table . '_table.php',
            $this->tableMigration($table),
        );
    }

    private function widgetsMigration(): string
    {
        return <<<'PHP'
        <?php

        use Illuminate\Database\Migrations\Migration;
        use Illuminate\Database\Schema\Blueprint;
        use Illuminate\Support\Facades\Schema;

        return new class extends Migration
        {
            public function up(): void
            {
                Schema::create('widgets', function (Blueprint $table): void {
                    $table->id();
                    $table->string('name');
                });
            }

            public function down(): void
            {
                Schema::dropIfExists('widgets');
            }
        };
        PHP;
    }

    private function tableMigration(string $table): string
    {
        return str_replace('__TABLE__', $table, <<<'PHP'
        <?php

        use Illuminate\Database\Migrations\Migration;
        use Illuminate\Database\Schema\Blueprint;
        use Illuminate\Support\Facades\Schema;

        return new class extends Migration
        {
            public function up(): void
            {
                Schema::create('__TABLE__', function (Blueprint $table): void {
                    $table->id();
                });
            }

            public function down(): void
            {
                Schema::dropIfExists('__TABLE__');
            }
        };
        PHP);
    }
}
