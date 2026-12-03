
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Token unik untuk QR Code peminjaman
            $table->string('qr_token', 64)
                ->nullable()
                ->unique();

            // Waktu mahasiswa melakukan check-in
            $table->timestamp('checked_in_at')
                ->nullable();

            // Petugas yang melakukan validasi QR
            $table->foreignId('checked_in_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropForeign(['checked_in_by']);
            $table->dropUnique(['qr_token_unique']);
            $table->dropColumn([
                'qr_token',
                'checked_in_at',
                'checked_in_by',
            ]);
        });
    }
};
