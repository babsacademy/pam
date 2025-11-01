<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageHelper
{
    /**
     * Get the URL for a product image
     */
    public static function getImageUrl(?string $path, string $fallback = null): string
    {
        if (!$path) {
            return $fallback ?? asset('assets/images/logo-al-maktoum.svg');
        }

        // If it's already a full URL
        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        // Clean up the path
        $cleanPath = self::cleanPath($path);

        // Check if file exists in public storage
        if (Storage::disk('public')->exists($cleanPath)) {
            return asset('storage/' . $cleanPath);
        }

        // Check if file exists in public folder
        if (file_exists(public_path($cleanPath))) {
            return asset($cleanPath);
        }

        // Return fallback
        return $fallback ?? asset('assets/images/logo-al-maktoum.svg');
    }

    /**
     * Clean up image path
     */
    private static function cleanPath(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $path = ltrim($path, '/');

        // Remove common prefixes
        if (Str::startsWith($path, 'public/')) {
            $path = substr($path, 7);
        }

        if (Str::startsWith($path, 'storage/app/public/')) {
            $path = substr($path, 18);
        }

        if (Str::startsWith($path, 'storage/')) {
            $path = substr($path, 8);
        }

        return $path;
    }

    /**
     * Store an uploaded image
     */
    public static function storeImage($file, string $directory = 'products'): string
    {
        if (!$file) {
            return '';
        }

        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($directory, $filename, 'public');
    }

    /**
     * Delete an image
     */
    public static function deleteImage(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        $cleanPath = self::cleanPath($path);

        if (Storage::disk('public')->exists($cleanPath)) {
            return Storage::disk('public')->delete($cleanPath);
        }

        return false;
    }
}
