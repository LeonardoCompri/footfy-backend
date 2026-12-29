<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Federação Nacional de Futebol', 'Liga Internacional de Futebol'] as $name) {
            Organization::create(['name' => $name]);
        }
    }
}
