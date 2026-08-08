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
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->string('id_barcode')->nullable();
            $table->string('nama_gedung')->nullable();
            $table->decimal('harga', 15, 2)->nullable(); // Menyimpan harga satuan hasil pembagian
            $table->string('sumber_dana')->nullable();
            $table->date('tanggal_pembelian')->nullable();
            $table->string('foto')->nullable();
            $table->string('lokasi')->nullable();
            $table->decimal('biaya_perbaikan', 15, 2)->nullable();
            $table->string('kondisi')->nullable();
            $table->string('bukti_transaksi')->nullable(); // Menyimpan path file foto
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};
