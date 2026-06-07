<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_pengajuan_kp', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengajuan_kp_id')
                  ->constrained('pengajuan_kp')
                  ->cascadeOnDelete();

            $table->enum('jenis_dokumen', [
                'form_pendaftaran',
                'transkrip_nilai',
                'sertifikat_studi_ekskursi',
                'ktm',
                'surat_pengantar_kp',
                'surat_keterangan_kp'
            ]);

            $table->string('nama_file');
            $table->string('file_path');

            $table->enum('uploaded_by', [
                'mahasiswa',
                'admin'
            ]);

            $table->enum('status', [
                'uploaded',
                'verified',
                'revisi',
                'published'
            ])->default('uploaded');

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->unique(['pengajuan_kp_id', 'jenis_dokumen'], 'dokumen_pengajuan_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_pengajuan_kp');
    }
};