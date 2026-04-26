<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $levels = [
            ['code' => 'admin', 'name' => 'Admin'],
            ['code' => 'planner', 'name' => 'Planner'],
            ['code' => 'production', 'name' => 'Production'],
        ];

        foreach ($levels as $level) {
            \App\Models\UserLevel::create($level);
        }
    }
}
