<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentCategory;

class PaymentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Pendaftaran',
                'type' => 'once',
                'amount' => 75000,
            ],
            [
                'name' => 'SPP',
                'type' => 'monthly',
                'amount' => 275000,
            ],
            [
                'name' => 'Infaq Gelombang 1',
                'type' => 'once',
                'amount' => 2430000,
            ],
            [
                'name' => 'Infaq Gelombang 2',
                'type' => 'once',
                'amount' => 2630000,
            ],
            [
                'name' => 'Infaq Gelombang 3',
                'type' => 'once',
                'amount' => 2830000,
            ],
        ];

        foreach ($categories as $category) {
            PaymentCategory::create($category);
        }
    }
}