<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update enum status
        DB::statement("
            ALTER TABLE pengajuan_kp 
            MODIFY status ENUM(
                'pending',
                'disetujui_admin',
                'ditolak_admin',
                'disetujui_kaprodi',
                'ditolak_kaprodi'
            ) NOT NULL DEFAULT 'pending'
        ");

        // Tambah kolom catatan_kaprodi
        Schema::table('pengajuan_kp', function ($table) {
            $table->text('catatan_kaprodi')->nullable()->after('catatan_admin');
        });
    }

    public function down(): void
    {
        // Hapus kolom
        Schema::table('pengajuan_kp', function ($table) {
            $table->dropColumn('catatan_kaprodi');
        });

        // Balik enum ke semula
        DB::statement("
            ALTER TABLE pengajuan_kp 
            MODIFY status ENUM(
                'pending',
                'disetujui_admin',
                'ditolak_admin'
            ) NOT NULL DEFAULT 'pending'
        ");
    }
};