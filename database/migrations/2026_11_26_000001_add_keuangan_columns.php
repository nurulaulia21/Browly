<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Saldo dompet virtual (rupiah). Boleh negatif = tagihan komisi ke Browly.
            $table->bigInteger('saldo')->default(0)->after('avatar');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('komisi_persen', 5, 2)->default(0)->after('total_biaya');
            $table->unsignedInteger('komisi_nominal')->default(0)->after('komisi_persen');
            $table->unsignedInteger('pendapatan_pemilik')->default(0)->after('komisi_nominal');
            $table->timestamp('dana_diselesaikan_at')->nullable()->after('pendapatan_pemilik');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['komisi_persen', 'komisi_nominal', 'pendapatan_pemilik', 'dana_diselesaikan_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('saldo');
        });
    }
};
