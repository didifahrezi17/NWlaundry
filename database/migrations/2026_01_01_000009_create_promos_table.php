<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('badge')->nullable(); // e.g. "Promo Bed Cover", "Promo Cuci Komplit"
            $table->string('highlight_text'); // e.g. "Cuci 2 Bed Cover GRATIS 1 Bed Cover"
            $table->text('description')->nullable();
            $table->text('terms')->nullable(); // e.g. "Berlaku untuk pelanggan non-member"
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('order_num')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};
