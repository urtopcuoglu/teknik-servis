<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
        'notes',
    ];

    /**
     * Tam ad döner
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    /**
     * İlişkiler (sonra satın alımlar, servis işlemleri için)
     */
    // public function sales() { return $this->hasMany(Sale::class); }
    // public function services() { return $this->hasMany(Service::class); }
}

