<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Contracts\Console\Kernel;

abstract class TestCase extends BaseTestCase
{
    /**
     * Creates the application.
     */
    public function createApplication()
    {
        $app = require __DIR__ . '/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }

    /**
     * Assert that the given model or table record has been deleted from the database.
     */
    public function assertDeleted($modelOrTable, array $data = [])
    {
        if ($modelOrTable instanceof \Illuminate\Database\Eloquent\Model) {
            $table = $modelOrTable->getTable();
            $keyName = $modelOrTable->getKeyName();
            $this->assertDatabaseMissing($table, [$keyName => $modelOrTable->getKey()]);
        } else {
            $this->assertDatabaseMissing($modelOrTable, $data);
        }
    }
}
