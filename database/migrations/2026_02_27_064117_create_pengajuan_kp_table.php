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
    Schema::create('pengajuan_kp', function (Blueprint $table) {
        $table->id();

        // Relasi ke mahasiswa (users)
        $table->foreignId('user_id')
              ->constrained('users')
              ->cascadeOnDelete();

        // Data pengajuan
        $table->string('judul_kp');
        $table->string('nama_perusahaan');
        $table->text('alamat_perusahaan');

        // Status alur sistem
        $table->enum('status', [
            'pending',
            'disetujui_admin',
            'ditolak_admin',
            'menunggu_pembimbing',
            'berjalan',
            'selesai'
        ])->default('pending');

        // Catatan dari admin
        $table->text('catatan_admin')->nullable();

        // Relasi ke dosen pembimbing (users juga)
        $table->foreignId('dosen_pembimbing_id')
              ->nullable()
              ->constrained('users')
              ->nullOnDelete();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_kp');
    }
};
