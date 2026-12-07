<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mutasi_saldos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            // pendapatan | komisi_tunai | penarikan | penarikan_ditolak | setoran | penyesuaian
            $table->string('tipe', 30);
            $table->bigInteger('jumlah');          // positif = masuk, negatif = keluar
            $table->bigInteger('saldo_setelah');
            $table->string('keterangan');
            $table->string('referensi', 40)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_saldos');
    }
};
