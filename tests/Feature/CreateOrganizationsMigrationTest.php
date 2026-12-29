<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class CreateOrganizationsMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_refuses_to_run_when_championships_has_data(): void
    {
        DB::table('championships')->insert(['name' => 'Copa', 'created_at' => now(), 'updated_at' => now()]);
        $migration = require database_path('migrations/2026_12_17_213219_create_organizations_table.php');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('A tabela championships tem dados. Recrie o banco antes desta migration (plano da cobrança, seção 17.4).');

        $migration->up();
    }
}
