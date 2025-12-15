<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $programs = [
            ['name' => 'AB-PSYCH'],
            ['name' => 'BSBA'],
            ['name' => 'BSED'],
            ['name' => 'BEED'],
            ['name' => 'BSN'],
            ['name' => 'BSRT'],
            ['name' => 'MAED'],
            ['name' => 'DST'],
        ];

        foreach($programs as $program) {
            Program::create($program);
        }
    }
}
