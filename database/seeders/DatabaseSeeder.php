<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\PaymentCategorySeeder; // panggil class seeder

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // memanggil seeder PaymentCategorySeeder
        $this->call([
            PaymentCategorySeeder::class,
            AcademicYearsSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}