<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

abstract class TestCase extends BaseTestCase
{
    // migrations are handled explicitly in setUp()

    protected function setUp(): void
    {
        parent::setUp();

        // Ensure middleware aliases from Spatie are available during tests
        if ($this->app && isset($this->app['router'])) {
            $this->app['router']->aliasMiddleware('permission', PermissionMiddleware::class);
            $this->app['router']->aliasMiddleware('role', RoleMiddleware::class);
        }

        $connection = config('database.default');
        $database = config("database.connections.{$connection}.database");

        if ($database === ':memory:') {
            // For in-memory SQLite avoid `migrate:fresh` because it performs a DB wipe
            // which runs `VACUUM` and may fail inside a transaction. Instead run
            // the required migrations explicitly.
            Artisan::call('migrate', [
                '--database' => $connection,
                '--path' => 'database/migrations/0001_01_01_000000_create_users_table.php',
            ]);

            Artisan::call('migrate', [
                '--database' => $connection,
                '--path' => 'database/migrations/2026_07_09_000000_add_mobile_to_users.php',
            ]);

            Artisan::call('migrate', [
                '--database' => $connection,
                '--path' => 'database/migrations/2026_07_10_000001_create_personal_access_tokens_table.php',
            ]);

            Artisan::call('migrate', [
                '--database' => $connection,
                '--path' => 'database/migrations/2026_07_15_000001_create_provinces_table.php',
            ]);

            Artisan::call('migrate', [
                '--database' => $connection,
                '--path' => 'database/migrations/2026_07_15_000002_create_cities_table.php',
            ]);

            Artisan::call('migrate', [
                '--database' => $connection,
                '--path' => 'database/migrations/2026_07_19_000000_create_generic_workflow_tables.php',
            ]);

            Artisan::call('migrate', [
                '--database' => $connection,
                '--path' => 'database/migrations/2026_07_19_000001_add_workflow_instance_to_advertisements.php',
            ]);

            Artisan::call('migrate', [
                '--database' => $connection,
                '--path' => 'Modules/Advertisements/Database/Migrations',
            ]);

            Artisan::call('migrate', [
                '--database' => $connection,
                '--path' => 'Modules/Chat/Database/Migrations',
            ]);

            Artisan::call('migrate', [
                '--database' => $connection,
                '--path' => 'database/migrations/2026_07_15_000004_add_counters_to_advertisements_table.php',
            ]);

            Artisan::call('migrate', [
                '--database' => $connection,
                '--path' => 'database/migrations/2026_07_06_000000_create_permission_tables.php',
            ]);

            Artisan::call('migrate', [
                '--database' => $connection,
                '--path' => 'database/migrations/2026_07_13_000100_create_advertisement_favorites_and_views.php',
            ]);
        } else {
            Artisan::call('migrate:fresh', ['--database' => $connection]);
        }

        if (Schema::hasTable('roles')) {
            foreach (['user', 'operator', 'admin', 'senior-operator'] as $roleName) {
                Role::findOrCreate($roleName, 'web');
            }
        }
    }
}
