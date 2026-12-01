<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('division_id')->constrained('divisions')->cascadeOnDelete();
            $table->text('motivasi');
            $table->string('berkas_path');
            $table->enum('status_seleksi', ['menunggu_verifikasi', 'lolos_berkas', 'diterima', 'ditolak'])
                  ->default('menunggu_verifikasi');
            $table->text('catatan_panitia')->nullable();
            $table->dateTime('jadwal_wawancara')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'division_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};