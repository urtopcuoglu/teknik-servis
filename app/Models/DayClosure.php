<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DayClosure extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'total_sales',
        'total_cash',
        'total_card',
        'total_transfer',
        'total_payments',
        'net_amount',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];
}

