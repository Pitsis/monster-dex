<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Monster;

class MonsterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    // Weak Monster (Max 12 stats)
    Monster::create([
        'name' => 'Ink Slime',
        'hp' => 8,
        'initiative' => 4, // Total: 12
    ]);

    // Moderate Monster (Max 16 stats)
    Monster::create([
        'name' => 'Shadow Stalker',
        'hp' => 10,
        'initiative' => 6, // Total: 16
    ]);

    // Strong Monster (Max 20 stats)
    Monster::create([
        'name' => 'Gravelord',
        'hp' => 12,
        'initiative' => 8, // Total: 20
    ]);
}
}
