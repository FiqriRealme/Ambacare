<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
    Schema::table('obats', function (Blueprint $table) {
        $table->string('gambar')->nullable();
        $table->string('lokasi_rak')->nullable();
        $table->integer('stok_minimum')->default(10);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            //
        });
    }
};
