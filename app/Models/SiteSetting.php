<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\File;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class SiteSetting extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $fillable = [
        'hero_image_path',
        'hero_image_alt',
        'phone_primary',
        'phone_secondary',
        'whatsapp_number',
        'contact_email',
        'physical_address',
        'opening_hours',
        'facebook_url',
        'instagram_url',
    ];

    public function registerMediaCollections(): void
    {
        $disk = config('filament.default_filesystem_disk')
            ?? config('media-library.default_filesystem_disk')
            ?? 'public';

        $this->addMediaCollection('hero')
            ->useDisk($disk)
            ->singleFile()
            ->acceptsFile(fn (File $file) => Str::startsWith($file->mimeType, 'image/'));
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        if (! (extension_loaded('gd') || extension_loaded('imagick'))) {
            return;
        }

        $this->addMediaConversion('large')
            ->fit('contain', 1280, 960)
            ->format('webp')
            ->nonQueued();
    }

    protected function phonePrimary(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $this->formatPhoneForDisplay($value),
            set: fn (?string $value) => $this->sanitizePhone($value),
        );
    }

    protected function phoneSecondary(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $this->formatPhoneForDisplay($value),
            set: fn (?string $value) => $this->sanitizePhone($value),
        );
    }

    protected function whatsappNumber(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $this->formatPhoneForDisplay($value),
            set: fn (?string $value) => $this->sanitizePhone($value),
        );
    }

    private function sanitizePhone(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $digits = preg_replace('/[^\d]/', '', $value);

        if ($digits === '' || $digits === null) {
            return null;
        }

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        if (strlen($digits) === 9) {
            $digits = '221' . $digits;
        }

        if (! str_starts_with($digits, '0') && ! str_starts_with($digits, '221')) {
            // Assume already includes country code without plus; keep as is.
        }

        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            $digits = '221' . substr($digits, 1);
        }

        return '+' . ltrim($digits, '+');
    }

    private function formatPhoneForDisplay(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        $digits = preg_replace('/[^\d]/', '', $value);

        if ($digits === '') {
            return null;
        }

        if (strlen($digits) === 9) {
            $digits = '221' . $digits;
        }

        if (str_starts_with($digits, '221') && strlen($digits) === 12) {
            $national = substr($digits, 3);

            return '+221 ' . substr($national, 0, 2) . ' ' . substr($national, 2, 3) . ' ' . substr($national, 5, 2) . ' ' . substr($national, 7, 2);
        }

        return '+' . $digits;
    }
}
