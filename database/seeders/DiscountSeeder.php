<?php

namespace Database\Seeders;

use App\Models\Discount;
use Illuminate\Database\Seeder;

class DiscountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $discounts = [
            [
                'name'   => 'Full Payment',
                'type'   => 'PERCENTAGE',
                'amount' => 6
            ],
            [
                'name'   => 'Academic Scholar(100%)',
                'type'   => 'PERCENTAGE',
                'amount' => 100
            ],
            [
                'name'   => 'Academic Scholar(50%)',
                'type'   => 'PERCENTAGE',
                'amount' => 50
            ],
            [
                'name'   => 'OTHERS',
                'type'   => 'CASH',
                'amount' => 0
            ],
        ];

        foreach($discounts as $discount) {
            Discount::create($discount);
        }
    }
}
