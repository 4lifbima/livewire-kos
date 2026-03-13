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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice')->unique();
            $table->foreignId('kontrak_id')->constrained()->cascadeOnDelete();
            $table->foreignId('penghuni_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kamar_id')->constrained()->cascadeOnDelete();
            $table->integer('bulan');
            $table->integer('tahun');
            $table->integer('jumlah_bayar');
            $table->integer('denda')->default(0);
            $table->integer('total_bayar');
            $table->date('tanggal_bayar')->nullable();
            $table->date('tanggal_jatuh_tempo');
            $table->enum('status', ['lunas', 'belum_lunas', 'terlambat'])->default('belum_lunas');
            $table->enum('metode_pembayaran', ['tunai', 'transfer'])->nullable();
            $table->string('bukti_bayar')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
