<?php

namespace Tests\Concerns;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

trait RefreshesPublicCatalogDatabase
{
    use RefreshDatabase;

    protected function afterRefreshingDatabase(): void
    {
        // The fixture owns the outer transaction. Set the public routes' isolation before
        // their first fixture query, so unrelated commits cannot change the request snapshot.
        DB::statement('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
    }
}
