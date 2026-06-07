<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_kp', function (Blueprint $table) {
            $table->enum('status_dokumen', [
                'belum_upload',
                'menunggu_verifikasi',
                'revisi',
                'lengkap'
            ])->default('belum_upload');

            $table->text('catatan_dokumen')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_kp', function (Blueprint $table) {
            $table->dropColumn(['status_dokumen', 'catatan_dokumen']);
        });
    }
};