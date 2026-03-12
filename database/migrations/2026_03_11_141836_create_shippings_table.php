<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('shippings', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_id')->unique(); // Contoh: #ABC-99012
            $table->string('destination');           // Contoh: RS. PERMATA IBU
            $table->string('status');                // ON DELIVERY, DELIVERED, DELAYED
            $table->date('date');                    // Tanggal pengiriman
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('shippings');
    }
};