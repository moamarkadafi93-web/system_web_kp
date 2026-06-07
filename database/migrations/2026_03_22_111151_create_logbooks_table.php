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
        Schema::create('logbooks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengajuan_kp_id')
                ->constrained('pengajuan_kp')
                ->cascadeOnDelete();

            $table->date('tanggal');
            $table->text('kegiatan');
            $table->text('keterangan')->nullable();

            $table->timestamps();

            // Optional: index biar query lebih cepat
            $table->index('pengajuan_kp_id');
            $table->index('tanggal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logbooks');
    }
};