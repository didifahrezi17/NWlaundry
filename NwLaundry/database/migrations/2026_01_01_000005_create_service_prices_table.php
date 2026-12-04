<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->string('speed_type', 30); // 'reguler', 'one_day', 'express', 'kilat'
            $table->decimal('price', 12, 2);
            $table->string('estimated_duration', 50); // e.g., '2-3 Hari', '24 Jam', '8 Jam', '4 Jam'
            $table->timestamps();

            $table->unique(['service_id', 'speed_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_prices');
    }
};
