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
        Schema::table('members', function (Blueprint $table) {
            // Menambahkan kolom baru untuk tanggal akhir langganan
            // nullable() berarti kolom ini boleh kosong (untuk member yang belum pernah langganan)
            // after('join_date') menempatkan kolom ini setelah kolom join_date agar rapi
            $table->date('subscription_end_date')->nullable()->after('join_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // Logika untuk menghapus kolom jika migrasi di-rollback
            $table->dropColumn('subscription_end_date');
        });
    }
};
