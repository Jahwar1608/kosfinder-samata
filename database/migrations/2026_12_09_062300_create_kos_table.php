<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('kos', function (Blueprint $table) {
    $table->id();
    $table->string('nama_kos');
    $table->text('alamat');
    $table->string('link_lokasi')->nullable();
    $table->decimal('jarak_km', 4, 2)->nullable();
    $table->integer('harga');
    $table->enum('periode_bayar', ['bulanan', 'tahunan'])->default('bulanan');
    $table->text('fasilitas');
    $table->text('aturan')->nullable();
    $table->string('kontak_diizinkan')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kos');
    }
};
