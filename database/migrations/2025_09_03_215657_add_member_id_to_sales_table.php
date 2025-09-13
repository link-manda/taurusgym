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
        Schema::table('sales', function (Blueprint $table) {
            // Menambahkan kolom member_id setelah user_id
            // Bisa null karena tidak semua penjualan dilakukan oleh member
            $table->foreignId('member_id')->nullable()->after('user_id')->constrained('members')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Hapus foreign key constraint terlebih dahulu
            $table->dropForeign(['member_id']);
            // Hapus kolomnya
            $table->dropColumn('member_id');
        });
    }
};
