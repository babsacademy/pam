<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\MediaCollections\Exceptions\InvalidConversion;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\File;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Product extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'image_path',
        'short_description',
        'description',
        'price_per_kg',
        'promo_price_per_kg',
        'stock_kg',
        'is_fresh_today',
        'is_active',
        'display_order',
    ];

    protected $casts = [
        'price_per_kg' => 'integer',
        'promo_price_per_kg' => 'integer',
        'stock_kg' => 'decimal:2',
        'is_fresh_today' => 'boolean',
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    protected $with = [
        'media',
        'images',
    ];

    protected $appends = [
        'effective_price_per_kg',
        'is_low_stock',
        'image_url',
        'gallery',
    ];

    /**
     * Relation : Catégorie
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Scope : Produits actifs
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope : Produits inactifs
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope : Produits frais du jour
     */
    public function scopeFresh(Builder $query): Builder
    {
        return $query->where('is_fresh_today', true);
    }

    /**
     * Scope : Produits en promotion
     */
    public function scopeOnPromo(Builder $query): Builder
    {
        return $query->whereNotNull('promo_price_per_kg')
            ->where('promo_price_per_kg', '>', 0);
    }

    /**
     * Scope : Produits en stock
     */
    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock_kg', '>', 0);
    }

    /**
     * Scope : Produits en rupture
     */
    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('stock_kg', '<=', 0);
    }

    /**
     * Scope : Stock faible
     */
    public function scopeLowStock(Builder $query, float $threshold = 5.0): Builder
    {
        return $query->where('stock_kg', '>', 0)
            ->where('stock_kg', '<', $threshold);
    }

    /**
     * Scope : Par catégorie
     */
    public function scopeByCategory(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope : Recherche
     */
    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('short_description', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%");
        });
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)
            ->orderBy('display_order')
            ->orderBy('id');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getEffectivePricePerKgAttribute(): string
    {
        return (string) ($this->promo_price_per_kg ?? $this->price_per_kg);
    }

    public function getIsLowStockAttribute(): bool
    {
        return (float) $this->stock_kg < 5;
    }

    public function getImageUrlAttribute(): string
    {
        $conversion = $this->canProcessMediaManipulations() ? 'medium' : null;

        if ($media = $this->getFirstMedia('primary')) {
            if ($url = $this->generateMediaUrl($media, $conversion)) {
                return $url;
            }
        }

        if ($media = $this->getFirstMedia('gallery')) {
            if ($url = $this->generateMediaUrl($media, $conversion)) {
                return $url;
            }
        }

        $primary = $this->resolveImagePath($this->image_path);

        if ($primary) {
            return $primary;
        }

        /** @var ProductImage|null $fallback */
        $fallback = $this->images->first();

        if ($fallback) {
            return $fallback->url;
        }

        return asset('assets/images/logo-al-maktoum.svg');
    }

    public function getGalleryAttribute(): array
    {
        $items = collect();

        $galleryConversion = $this->canProcessMediaManipulations() ? 'large' : null;

        if ($media = $this->getFirstMedia('primary')) {
            if ($url = $this->generateMediaUrl($media, $galleryConversion)) {
                $items->push([
                    'url' => $url,
                    'alt' => $this->name,
                ]);
            }
        }

        $this->getMedia('gallery')
            ->each(function (Media $media) use ($items, $galleryConversion) {
                if ($url = $this->generateMediaUrl($media, $galleryConversion)) {
                    $items->push([
                        'url' => $url,
                        'alt' => $media->getCustomProperty('alt_text') ?: ($media->name ?: $this->name),
                    ]);
                }
            });

        if ($items->isEmpty()) {
            $primary = $this->resolveImagePath($this->image_path);

            if ($primary) {
                $items->push([
                    'url' => $primary,
                    'alt' => $this->name,
                ]);
            }

            $this->images->each(function (ProductImage $image) use ($items) {
                $items->push([
                    'url' => $image->url,
                    'alt' => $image->alt_text ?: $this->name,
                ]);
            });
        }

        if ($items->isEmpty()) {
            $items->push([
                'url' => asset('assets/images/logo-al-maktoum.svg'),
                'alt' => $this->name,
            ]);
        }

        return $items
            ->filter(fn (array $item) => filled($item['url']))
            ->unique(fn (array $item) => $item['url'])
            ->values()
            ->all();
    }

    public function registerMediaCollections(): void
    {
        $disk = config('filament.default_filesystem_disk')
            ?? config('media-library.default_filesystem_disk')
            ?? 'public';

        $canProcessImages = $this->canProcessMediaManipulations();

        $primary = $this->addMediaCollection('primary')
            ->useDisk($disk)
            ->singleFile()
            ->acceptsFile(fn (File $file) => Str::startsWith($file->mimeType, 'image/'));

        if ($canProcessImages) {
            $primary->withResponsiveImages();
        }

        $gallery = $this->addMediaCollection('gallery')
            ->useDisk($disk)
            ->acceptsFile(fn (File $file) => Str::startsWith($file->mimeType, 'image/'));

        if ($canProcessImages) {
            $gallery->withResponsiveImages();
        }
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        if (! $this->canProcessMediaManipulations()) {
            return;
        }

        $this
            ->addMediaConversion('thumb')
            ->fit(Fit::Crop, 300, 300)
            ->format('webp')
            ->nonQueued();

        $this
            ->addMediaConversion('medium')
            ->fit(Fit::Contain, 720, 480)
            ->format('webp')
            ->nonQueued();

        $this
            ->addMediaConversion('large')
            ->fit(Fit::Contain, 1280, 720)
            ->format('webp')
            ->nonQueued();
    }

    protected function canProcessMediaManipulations(): bool
    {
        return extension_loaded('gd') || extension_loaded('imagick');
    }

    protected function generateMediaUrl(Media $media, ?string $conversion = null): ?string
    {
        $media = $this->ensureMediaIsPublic($media);

        if ($conversion && ! $media->hasGeneratedConversion($conversion)) {
            $conversion = null;
        }

        try {
            return $conversion ? $media->getUrl($conversion) : $media->getUrl();
        } catch (InvalidConversion) {
            return $media->getUrl();
        }
    }

    protected function ensureMediaIsPublic(Media $media): Media
    {
        if ($media->disk === 'public') {
            return $media;
        }

        if ($media->generated_conversions && $media->conversions_disk === 'public') {
            return $media;
        }

        $absolutePath = $media->getPath();

        if (! $absolutePath || ! file_exists($absolutePath)) {
            return $media;
        }

        tap($media)->forceFill([
            'disk' => 'public',
            'conversions_disk' => 'public',
        ])->save();

        return $media;
    }

    protected function resolveImagePath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $rawPath = str_replace('\\', '/', $path);
        $rawPath = ltrim($rawPath, '/');

        if (Str::startsWith($rawPath, ['public/'])) {
            $rawPath = substr($rawPath, 7);
        }

        if (Str::startsWith($rawPath, ['storage/app/public/'])) {
            $rawPath = substr($rawPath, 18);
        }

        if (filter_var($rawPath, FILTER_VALIDATE_URL)) {
            return $rawPath;
        }

        if (Str::startsWith($rawPath, ['storage/'])) {
            return asset($rawPath);
        }

        if (Str::startsWith($rawPath, ['http://', 'https://', '//'])) {
            return $rawPath;
        }

        /** @var FilesystemAdapter $publicDisk */
        $publicDisk = Storage::disk('public');

        if ($publicDisk->exists($rawPath)) {
            return $publicDisk->url($rawPath);
        }

        return asset($rawPath);
    }

    /**
     * Vérifier si le produit est en promotion
     */
    public function isOnPromo(): bool
    {
        return $this->promo_price_per_kg !== null && $this->promo_price_per_kg > 0;
    }

    /**
     * Vérifier si le produit est en stock
     */
    public function isInStock(): bool
    {
        return $this->stock_kg > 0;
    }

    /**
     * Vérifier si stock suffisant pour quantité donnée
     */
    public function hasStock(float $quantity): bool
    {
        return $this->stock_kg >= $quantity;
    }

    /**
     * Diminuer le stock
     */
    public function decreaseStock(float $quantity): void
    {
        $this->decrement('stock_kg', $quantity);
    }

    /**
     * Augmenter le stock
     */
    public function increaseStock(float $quantity): void
    {
        $this->increment('stock_kg', $quantity);
    }
}
