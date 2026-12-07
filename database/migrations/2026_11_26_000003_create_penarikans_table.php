<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penarikans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('jumlah');
            $table->string('tipe_tujuan', 10);        // bank | ewallet
            $table->string('nama_tujuan', 40);        // BCA, GoPay, dst.
            $table->string('nomor_tujuan', 40);
            $table->string('atas_nama', 80);
            $table->string('status', 15)->default('MENUNGGU'); // MENUNGGU | SELESAI | DITOLAK
            $table->string('no_referensi', 60)->nullable();
            $table->text('catatan_admin')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diproses_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penarikans');
    }
};
