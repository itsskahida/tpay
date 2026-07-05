<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentCategory extends Model
{
    use HasFactory;

    protected $table = 'payment_categories'; // optional, Laravel otomatis mengira nama tabel

    protected $fillable = [
        'name',
        'type',
        'amount',
    ];
}