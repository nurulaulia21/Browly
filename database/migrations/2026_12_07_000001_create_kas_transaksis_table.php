<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kas_transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('jenis'); // tarik = dana keluar dari kas Browly, setor = dana masuk ke kas Browly
            $table->unsignedBigInteger('jumlah');
            $table->string('tipe_tujuan')->nullable(); // bank / ewallet
            $table->string('nama_tujuan')->nullable(); // tujuan penarikan atau sumber setoran
            $table->string('nomor_tujuan')->nullable();
            $table->string('atas_nama')->nullable();
            $table->string('no_referensi')->nullable();
            $table->string('catatan', 300)->nullable();
            $table->bigInteger('kas_setelah'); // posisi kas virtual setelah transaksi ini
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['jenis', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_transaksis');
    }
};
