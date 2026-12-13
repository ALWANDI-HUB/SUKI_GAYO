<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'variety',
        'origin',
        'farm',
        'farmer',
        'elevation',
        'processing',
        'harvest',
        'flavor_notes',
        'sca_score',
        'lot_number',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'sca_score'  => 'decimal:2',
        'sort_order' => 'integer',
    ];

    // -----------------------------------------------
    // Relationships
    // -----------------------------------------------

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasMany
    {
        return $this->hasMany(ProductImage::class)->where('is_primary', true)->limit(1);
    }

    // -----------------------------------------------
    // Scopes
    // -----------------------------------------------

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // -----------------------------------------------
    // Helpers
    // -----------------------------------------------

    public function getPrimaryImageUrlAttribute(): ?string
    {
        $primary = $this->images->firstWhere('is_primary', true)
            ?? $this->images->first();
        return $primary ? asset('storage/' . $primary->path) : null;
    }

    public function getWhatsappMessageAttribute(): string
    {
        return urlencode("Halo SUKI GAYO, saya tertarik dengan produk {$this->name}. Saya ingin mendapatkan informasi lebih lanjut.");
    }

    // -----------------------------------------------
    // Auto-slug
    // -----------------------------------------------

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }
}
