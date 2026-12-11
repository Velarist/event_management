<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom booth_held_until untuk mencatat kapan hold booth akan kedaluwarsa.
     * Booth yang pending dengan booth_held_until < now() dianggap expired dan bisa diambil peserta lain.
     */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->timestamp('booth_held_until')->nullable()->after('booth_numbers')
                  ->comment('Waktu kedaluwarsa hold booth (2 jam dari saat booth dipilih). NULL jika tidak ada hold aktif.');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn('booth_held_until');
        });
    }
};
