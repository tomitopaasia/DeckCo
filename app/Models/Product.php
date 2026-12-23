<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = ['category_id', 'brand_id', 'name', 'description', 'price', 'sizes', 'is_popular'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sizes' => 'array',
            'is_popular' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Aadressis kasutatav nimi tehakse üks kord, et vanad lingid ei läheks katki.
        static::creating(function (Product $product) {
            $base = Str::slug($product->name) ?: 'toode';
            $slug = $base;

            for ($i = 2; static::where('slug', $slug)->exists(); $i++) {
                $slug = "$base-$i";
            }

            $product->slug = $slug;
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('id');
    }

    /** Toodete lehe otsing, filtrid ja järjekord. */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when($filters['otsi'] ?? null, fn ($q, $text) => $q->where('name', 'like', "%$text%"))
            ->when($filters['kategooria'] ?? null, fn ($q, $id) => $q->where('category_id', $id))
            ->when($filters['brand'] ?? null, fn ($q, $id) => $q->where('brand_id', $id))
            ->when($filters['max_hind'] ?? null, fn ($q, $price) => $q->where('price', '<=', $price));

        match ($filters['jarjesta'] ?? 'uued') {
            'odavad' => $query->orderBy('price'),
            'kallid' => $query->orderByDesc('price'),
            default => $query->latest(),
        };

        $query->orderByDesc('id');
    }
}
