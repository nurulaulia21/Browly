<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('setorans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('jumlah');
            $table->string('metode', 10);             // qris | transfer
            // MENUNGGU_PEMBAYARAN | MENUNGGU_KONFIRMASI | DIKONFIRMASI | DITOLAK
            $table->string('status', 20)->default('MENUNGGU_PEMBAYARAN');
            $table->string('bank_pengirim', 40)->nullable();
            $table->string('nama_pengirim', 80)->nullable();
            $table->string('no_referensi', 60)->nullable();
            $table->text('catatan')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diproses_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setorans');
    }
};
