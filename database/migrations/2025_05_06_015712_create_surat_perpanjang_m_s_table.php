<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('surat_perpanjang_m_s', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nim');
            $table->string('no_hp');
            $table->string('email');
            $table->enum('departemen', ['Statistika', 'Geofisika dan Meteorologi', 'Biologi', 'Kimia', 'Matematika', 'Ilmu Komputer', 'Fisika', 'Biokimia']);
            $table->enum('strata', ['S1', 'S2', 'S3']); // S1, S2, S3
            $table->string('program_studi');
            $table->string('tahun_akademik');
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->string('dosen_pembimbing');
            $table->string('tahun_akhir_perpanjang');
            $table->string('file_tabel');
            $table->string('status')->default('pending'); // pending, disetujui, ditolak
            $table->text('catatan')->nullable(); //catatan dari unit kerja
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('surat_perpanjang_m_s');
    }
};
