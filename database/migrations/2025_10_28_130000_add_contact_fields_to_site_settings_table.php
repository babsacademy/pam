<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('phone_primary')->nullable()->after('hero_image_alt');
            $table->string('phone_secondary')->nullable()->after('phone_primary');
            $table->string('whatsapp_number')->nullable()->after('phone_secondary');
            $table->string('contact_email')->nullable()->after('whatsapp_number');
            $table->string('physical_address')->nullable()->after('contact_email');
            $table->string('opening_hours')->nullable()->after('physical_address');
            $table->string('facebook_url')->nullable()->after('opening_hours');
            $table->string('instagram_url')->nullable()->after('facebook_url');
        });

        DB::table('site_settings')
            ->where('id', 1)
            ->update([
                'phone_primary' => '+221 78 454 43 43',
                'phone_secondary' => '+221 78 454 42 42',
                'whatsapp_number' => '+221 78 454 43 43',
                'contact_email' => 'contact@poissonnerie-almaktoum.com',
                'physical_address' => 'Nouakchott, Mauritanie',
                'opening_hours' => 'Tous les jours · 7h00 - 21h00',
                'facebook_url' => 'https://facebook.com/poissoneriealmaktoum',
                'instagram_url' => 'https://instagram.com/poissoneriealmaktoum',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'phone_primary',
                'phone_secondary',
                'whatsapp_number',
                'contact_email',
                'physical_address',
                'opening_hours',
                'facebook_url',
                'instagram_url',
            ]);
        });
    }
};
