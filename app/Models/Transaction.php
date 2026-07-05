<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis',
        'category_id',
        'month',
        'year',
        'amount',
        'status',
        'payment_method',
        'paid_at',
        'academic_year_id',
    ];

    // Relasi ke kategori pembayaran
    public function category()
    {
        return $this->belongsTo(PaymentCategory::class, 'category_id');
    }

    // Relasi ke tahun ajaran
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }
}