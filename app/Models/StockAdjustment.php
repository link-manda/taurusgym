<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'quantity_change', // Menggunakan 'quantity_change'
        'type',
        'reason', // Menggunakan 'reason'
        'adjustment_date', // Menambahkan 'adjustment_date'
    ];

    protected $casts = [
        'adjustment_date' => 'datetime',
    ];
}
