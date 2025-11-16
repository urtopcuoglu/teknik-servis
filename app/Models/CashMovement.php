<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'movement_date',
        'type',
        'amount',
        'category',
        'description',
    ];

    protected $casts = [
        'movement_date' => 'datetime',
    ];
}

