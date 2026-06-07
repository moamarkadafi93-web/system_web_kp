<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_kp', function (Blueprint $table) {
            $table->integer('nilai_angka')->nullable()->after('dosen_pembimbing_id');
            $table->string('nilai_huruf', 2)->nullable()->after('nilai_angka');
            $table->text('catatan_dosen')->nullable()->after('nilai_huruf');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_kp', function (Blueprint $table) {
            $table->dropColumn(['nilai_angka', 'nilai_huruf', 'catatan_dosen']);
        });
    }
};