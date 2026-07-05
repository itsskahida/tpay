<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\PaymentCategory;
use App\Models\AcademicYear;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $academicYear = AcademicYear::first() ?? AcademicYear::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027
        ]);

        $sppCategory = PaymentCategory::where('name', 'SPP')->first();
        $daftarCategory = PaymentCategory::where('name', 'Pendaftaran')->first();

        $nisnList = ['6321','6322','6323']; // contoh NISN

        foreach ($nisnList as $nisn) {
            // Pendaftaran sekali, set bulan/tahun awal tahun ajaran
            Transaction::create([
                'nisn' => $nisn,
                'category_id' => $daftarCategory->id,
                'month' => 7, // Juli
                'year' => $academicYear->start_year,
                'amount' => $daftarCategory->amount,
                'status' => 'pending',
                'payment_method' => 'cash',
                'academic_year_id' => $academicYear->id
            ]);

            // SPP tiap bulan Juli - Juni
            $months = array_merge(range(7,12), range(1,6));
            foreach ($months as $m) {
                $year = $m >= 7 ? $academicYear->start_year : $academicYear->end_year;
                Transaction::create([
                    'nisn' => $nisn,
                    'category_id' => $sppCategory->id,
                    'month' => $m,
                    'year' => $year,
                    'amount' => $sppCategory->amount,
                    'status' => 'pending',
                    'payment_method' => 'cash',
                    'academic_year_id' => $academicYear->id
                ]);
            }
        }
    }
}