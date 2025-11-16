<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    // Slug otomatik oluşturma
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    // Üst kategori (parent)
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Alt kategoriler (children)
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('order');
    }

    // Bu kategoriye ait ürünler
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // Tüm alt kategorileri recursive olarak getir
    public function allChildren(): HasMany
    {
        return $this->children()->with('allChildren');
    }

    // Kategori yolu (Breadcrumb için)
    public function getPathAttribute(): string
    {
        $path = [$this->name];
        $parent = $this->parent;

        while ($parent) {
            array_unshift($path, $parent->name);
            $parent = $parent->parent;
        }

        return implode(' > ', $path);
    }

    // Sadece ana kategoriler (parent_id null olanlar)
    public function scopeRootCategories($query)
    {
        return $query->whereNull('parent_id')->orderBy('order');
    }

    // Aktif kategoriler
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
