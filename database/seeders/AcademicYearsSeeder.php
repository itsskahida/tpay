<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AcademicYear;

class AcademicYearsSeeder extends Seeder
{
    public function run(): void
    {
        $years = [
            ['name' => '2025/2026', 'start_year' => 2025, 'end_year' => 2026],
            ['name' => '2026/2027', 'start_year' => 2026, 'end_year' => 2027],
            ['name' => '2027/2028', 'start_year' => 2027, 'end_year' => 2028],
        ];

        foreach ($years as $year) {
            AcademicYear::create($year);
        }
    }
}