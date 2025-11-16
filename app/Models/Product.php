<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'category_id',
        'condition',
        'barcode',
        'sku',
        'stock_quantity',
        'min_stock_level',
        'purchase_price',
        'sale_price',
        'brand',
        'model',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'stock_quantity' => 'integer',
        'min_stock_level' => 'integer',
        'purchase_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
    ];

    // Slug otomatik oluşturma
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }

            // SKU otomatik oluştur (eğer yoksa)
            if (empty($product->sku)) {
                $product->sku = 'PRD-' . strtoupper(Str::random(8));
            }
        });
    }

    // Kategori ilişkisi
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Stok durumu kontrolü
    public function getStockStatusAttribute(): string
    {
        if ($this->stock_quantity <= 0) {
            return 'out_of_stock';
        } elseif ($this->stock_quantity <= $this->min_stock_level) {
            return 'low_stock';
        }
        return 'in_stock';
    }

    // Stok durumu rengi
    public function getStockStatusColorAttribute(): string
    {
        return match($this->stock_status) {
            'out_of_stock' => 'danger',
            'low_stock' => 'warning',
            'in_stock' => 'success',
            default => 'secondary',
        };
    }

    // Stok durumu metni
    public function getStockStatusTextAttribute(): string
    {
        return match($this->stock_status) {
            'out_of_stock' => 'Stokta Yok',
            'low_stock' => 'Düşük Stok',
            'in_stock' => 'Stokta Var',
            default => 'Bilinmiyor',
        };
    }

    // Durum metni (Türkçe)
    public function getConditionTextAttribute(): string
    {
        return $this->condition === 'new' ? 'Sıfır' : 'İkinci El';
    }

    // Kar marjı hesaplama
    public function getProfitMarginAttribute(): float
    {
        if ($this->purchase_price <= 0) {
            return 0;
        }
        return (($this->sale_price - $this->purchase_price) / $this->purchase_price) * 100;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock_quantity', '<=', 'min_stock_level');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock_quantity', '<=', 0);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    public function scopeByCondition($query, string $condition)
    {
        return $query->where('condition', $condition);
    }

    public function scopeSearch($query, ?string $search)
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('sku', 'like', "%{$search}%")
              ->orWhere('barcode', 'like', "%{$search}%")
              ->orWhere('brand', 'like', "%{$search}%")
              ->orWhere('model', 'like', "%{$search}%");
        });
    }
}
