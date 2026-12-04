<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name')->default('NWlaundry');
            $table->string('logo')->nullable();
            $table->string('hero_title');
            $table->text('hero_subtitle');
            $table->text('promotion_text')->nullable();
            $table->string('main_whatsapp', 30);
            $table->string('pickup_radius', 50)->default('3 km');
            $table->text('business_address');
            $table->string('operating_hours');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_profiles');
    }
};
