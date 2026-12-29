<?php

namespace Database\Seeders;

use App\Models\Championship;
use App\Models\Organization;
use Database\Seeders\Support\FootballData;
use Illuminate\Database\Seeder;

class ChampionshipSeeder extends Seeder
{
    private const SECOND_ORGANIZATION_KEYS = ['premier_league', 'la_liga'];

    public function run(): void
    {
        [$first, $second] = Organization::query()->orderBy('id')->take(2)->pluck('id')->all();
        $now = now();

        $rows = collect(FootballData::championships())
            ->map(fn (string $name, string $key) => [
                'organization_id' => in_array($key, self::SECOND_ORGANIZATION_KEYS, true) ? $second : $first,
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->values()
            ->all();

        Championship::insert($rows);
    }
}
