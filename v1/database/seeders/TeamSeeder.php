<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Team::create([
            'name' => 'Example Team',
            'user_id' => 1, // Replace with an existing user ID
            'personal_team' => false,
        ]);
    }
}
