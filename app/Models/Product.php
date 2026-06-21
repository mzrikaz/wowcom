<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * @property string $id
 * @property string $name
 * @property string $slug
 * @property string|null $sku
 * @property string|null $short_description
 * @property string|null $description
 * @property array|null $images
 * @property float $sale_price
 * @property float|null $regular_price
 * @property int $stock_quantity
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'name',
    'slug',
    'sku',
    'short_description',
    'description',
    'images',
    'sale_price',
    'regular_price',
    'stock_quantity',
])]
class Product extends Model
{
    use HasFactory, HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'images' => 'array',
        ];
    }

    /**
     * Get image paths resolved to public URLs.
     *
     * @return array<string>
     */
    public function getImageUrlsAttribute(): array
    {
        return collect($this->images ?? [])
            ->map(fn (string $path) => str_starts_with($path, 'http') ? $path : Storage::disk('public')->url($path))
            ->all();
    }

    /**
     * Get the collections this product belongs to.
     */
    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class)
            ->withPivot('sort_order', 'is_primary');
    }

    /**
     * Get the primary collection for this product.
     */
    public function primaryCollection(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class)
            ->withPivot('sort_order', 'is_primary')
            ->wherePivot('is_primary', true);
    }
}
