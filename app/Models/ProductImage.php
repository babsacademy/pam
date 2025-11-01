<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property-read string $url
 */
class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'path',
        'alt_text',
        'display_order',
    ];

    protected $casts = [
        'display_order' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected function url(): Attribute
    {
        return Attribute::get(function (): string {
            if (! $this->path) {
                return asset('assets/images/logo-al-maktoum.svg');
            }

            $normalized = ltrim(str_replace('\\', '/', $this->path), '/');

            if (filter_var($normalized, FILTER_VALIDATE_URL)) {
                return $normalized;
            }

            if (Str::startsWith($normalized, ['storage/'])) {
                return asset($normalized);
            }

            if (Storage::disk('public')->exists($normalized)) {
                return Storage::disk('public')->url($normalized);
            }

            return asset($normalized);
        });
    }
}
