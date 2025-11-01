<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                FileUpload::make('hero_image_path')
                    ->label('Image Hero (page d\'accueil)')
                    ->image()
                    ->directory('homepage')
                    ->imageEditor()
                    ->panelLayout('integrated')
                    ->imagePreviewHeight('200')
                    ->columnSpanFull(),
                TextInput::make('hero_image_alt')
                    ->label('Texte alternatif (SEO)')
                    ->maxLength(255)
                    ->columnSpanFull(),
                TextInput::make('phone_primary')
                    ->label('Téléphone principal')
                    ->tel()
                    ->maxLength(50)
                    ->required()
                    ->columnSpan(1),
                TextInput::make('phone_secondary')
                    ->label('Téléphone secondaire')
                    ->tel()
                    ->maxLength(50)
                    ->columnSpan(1),
                TextInput::make('whatsapp_number')
                    ->label('Numéro WhatsApp')
                    ->tel()
                    ->maxLength(50)
                    ->helperText('Utilisé pour le bouton WhatsApp et le lien du site.')
                    ->columnSpan(1),
                TextInput::make('contact_email')
                    ->label('E-mail de contact')
                    ->email()
                    ->maxLength(150)
                    ->columnSpan(1),
                Textarea::make('physical_address')
                    ->label('Adresse physique')
                    ->rows(2)
                    ->maxLength(255)
                    ->columnSpanFull(),
                TextInput::make('opening_hours')
                    ->label('Horaires d\'ouverture')
                    ->maxLength(255)
                    ->columnSpanFull(),
                TextInput::make('facebook_url')
                    ->label('Lien Facebook')
                    ->url()
                    ->maxLength(255)
                    ->columnSpan(1),
                TextInput::make('instagram_url')
                    ->label('Lien Instagram')
                    ->url()
                    ->maxLength(255)
                    ->columnSpan(1),
            ]);
    }
}
