<?php

namespace Database\Seeders;

use App\Models\Fee;
use Illuminate\Database\Seeder;

class FeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $fees = [
            [
                'name' => 'Tuition Per Unit',
                'type' => 'NORMAL'
            ],
            [
                'name' => 'Entrance Fees',
                'type' => 'NORMAL',
            ],
            [
                'name' => 'Miscellaneous Fees',
                'type' => 'NORMAL',
            ],
            [
                'name' => 'Affiliation Fee',
                'type' => 'OTHERS',
            ],
            [
                'name' => 'Computer Lab Fee',
                'type' => 'OTHERS',
            ],
            [
                'name' => 'LMS',
                'type' => 'OTHERS',
            ],
            [
                'name' => 'Energy Fee',
                'type' => 'OTHERS',
            ],
            [
                'name' => 'Petition Subjects',
                'type' => 'OTHERS',
            ],
            [
                'name' => 'OTHERS',
                'type' => 'OTHERS',
            ],
        ];

        foreach($fees as $fee) {
            Fee::create($fee);
        }
    }
}
