<?php

namespace App\View\ViewModels;

use App\Models\SiteSetting;
use Illuminate\Support\Arr;

class SiteInfoViewModel
{
    protected ?SiteSetting $settings;

    public function __construct(?SiteSetting $settings)
    {
        $this->settings = $settings;
    }

    public static function fromSettings(?SiteSetting $settings): self
    {
        return new self($settings);
    }

    public function heroImageUrl(): string
    {
        $heroMedia = $this->settings?->getMedia('hero')->first();

        if ($heroMedia) {
            return $heroMedia->getUrl();
        }

        if ($this->settings?->hero_image_path) {
            return asset($this->settings->hero_image_path);
        }

        return asset('assets/images/maktoum.jpg');
    }

    public function heroImageAlt(): string
    {
        $heroMedia = $this->settings?->getMedia('hero')->first();

        return $heroMedia?->getCustomProperty('alt_text')
            ?? $this->settings?->hero_image_alt
            ?? 'Poissonnerie Al Maktoum — Tradition & qualité';
    }

    public function toArray(): array
    {
        return [
            'hero_image_url' => $this->heroImageUrl(),
            'hero_image_alt' => $this->heroImageAlt(),
            'phone_primary' => $this->settings ? Arr::get($this->settings->getAttributes(), 'phone_primary') : null,
            'phone_secondary' => $this->settings ? Arr::get($this->settings->getAttributes(), 'phone_secondary') : null,
            'whatsapp_number' => $this->settings ? Arr::get($this->settings->getAttributes(), 'whatsapp_number') : null,
            // use attributes array to avoid strict-mode exceptions when column missing
            'contact_email' => $this->settings ? Arr::get($this->settings->getAttributes(), 'contact_email') : null,
            'physical_address' => $this->settings ? Arr::get($this->settings->getAttributes(), 'physical_address') : null,
            'opening_hours' => $this->settings ? Arr::get($this->settings->getAttributes(), 'opening_hours') : null,
            'facebook_url' => $this->settings ? Arr::get($this->settings->getAttributes(), 'facebook_url') : null,
            'instagram_url' => $this->settings ? Arr::get($this->settings->getAttributes(), 'instagram_url') : null,
        ];
    }
}
