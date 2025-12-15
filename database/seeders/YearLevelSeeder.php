<?php

namespace Database\Seeders;

use App\Models\YearLevel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class YearLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $yearLevels = [
            ['name' => 'FIRST'],
            ['name' => 'SECOND'],
            ['name' => 'THIRD'],
            ['name' => 'FOURTH'],
        ];

        foreach($yearLevels as $yearLevel) {
            YearLevel::create($yearLevel);
        }
    }
}
