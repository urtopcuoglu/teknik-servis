<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'record_number',
        'customer_id',
        'brand',
        'model',
        'problem_description',
        'status',
        'received_by',
        'handled_by',
        'received_date',
        'completed_date',
        'notes',
        'cost',
    ];

    protected $casts = [
        'received_date' => 'date',
        'completed_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($record) {
            if (empty($record->record_number)) {
                $record->record_number = 'SRV-' . date('Ymd') . '-' . str_pad(static::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ServiceUpdate::class);
    }

    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'yeni' => 'Yeni',
            'parca_bekleniyor' => 'Parça Bekleniyor',
            'atolyede' => 'Atölyede',
            'hazir' => 'Hazır',
            'teslim_edildi' => 'Teslim Edildi',
            'iptal' => 'İptal',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        $colors = [
            'yeni' => 'primary',
            'parca_bekleniyor' => 'warning',
            'atolyede' => 'info',
            'hazir' => 'success',
            'teslim_edildi' => 'secondary',
            'iptal' => 'danger',
        ];
        return $colors[$this->status] ?? 'secondary';
    }
}
