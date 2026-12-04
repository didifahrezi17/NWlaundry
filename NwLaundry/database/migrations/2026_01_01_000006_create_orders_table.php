<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique(); // e.g. ORD-001
            $table->foreignId('outlet_id')->nullable()->constrained('outlets')->onDelete('set null');
            $table->string('outlet_name_snapshot');
            $table->string('customer_name');
            $table->string('customer_whatsapp', 30);
            $table->text('pickup_address');
            $table->date('pickup_date');
            $table->string('pickup_time', 30);
            $table->string('completion_action', 50); // 'Langsung Kirim' or 'Ambil Sendiri'
            $table->string('speed_type', 30); // 'reguler', 'one_day', 'express', 'kilat'
            $table->text('notes')->nullable();
            $table->decimal('total_price', 14, 2)->default(0);
            $table->string('status', 50)->default('Menunggu Konfirmasi'); // 'Menunggu Konfirmasi', 'Dijemput', 'Diproses', 'Selesai', 'Dibatalkan'
            $table->timestamp('ordered_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
