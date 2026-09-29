<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'sku',
        'brand_id',
        'category_id',
        'sub_category_id',
        'thumbnail',
        'short_description',
        'description',
        'price',
        'discount_type',
        'discount',
        'unit',
        'skin_type',
        'routine_step',
        'key_benefits',
        'ingredients',
        'how_to_use',
        'stock',
        'rating',
        'reviews_count',
        'is_featured',
        'is_bestseller',
        'is_new_arrival',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'rating' => 'decimal:2',
        'reviews_count' => 'integer',
        'stock' => 'integer',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'is_new_arrival' => 'boolean',
        'status' => 'boolean',
    ];

    protected $appends = [
        'final_price',
        'formatted_price',
        'formatted_final_price',
        'discount_percentage',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
            if (empty($product->sku)) {
                $product->sku = 'SC-' . strtoupper(Str::random(6));
            }
        });
    }

    public function getFinalPriceAttribute(): float
    {
        $price = (float) $this->price;
        $discount = (float) $this->discount;

        if ($discount <= 0) {
            return $price;
        }

        if ($this->discount_type === 'percent') {
            return round($price - ($price * ($discount / 100)), 2);
        }

        return round(max(0, $price - $discount), 2);
    }

    public function getFormattedPriceAttribute(): string
    {
        return '₹' . number_format($this->price, 2);
    }

    public function getFormattedFinalPriceAttribute(): string
    {
        return '₹' . number_format($this->final_price, 2);
    }

    public function getDiscountPercentageAttribute(): int
    {
        if ($this->price <= 0 || $this->discount <= 0) {
            return 0;
        }
        if ($this->discount_type === 'percent') {
            return (int) round($this->discount);
        }
        return (int) round(($this->discount / $this->price) * 100);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'sub_category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function attributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->where('status', 'approved');
    }

    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }
}
