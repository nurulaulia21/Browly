<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            // Titik koordinat lokasi barang (diisi pemilik lewat Maps) untuk hitung jarak pengantaran otomatis
            $table->decimal('latitude', 10, 7)->nullable()->after('lokasi_id');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });
    }
};
