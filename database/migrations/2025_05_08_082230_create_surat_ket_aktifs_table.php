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
        Schema::create('surat_ket_aktifs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nim');
            $table->string('no_hp');
            $table->string('email');
            $table->enum('departemen', ['Statistika', 'Geofisika dan Meteorologi', 'Biologi', 'Kimia', 'Matematika', 'Ilmu Komputer', 'Fisika', 'Biokimia']);
            $table->enum('strata', ['S1', 'S2', 'S3']); // S1, S2, S3
            $table->string('program_studi');
            $table->enum('semester', ['1 (satu)', '2 (dua)', '3 (tiga)', '4 (empat)', '5 (lima)', '6 (enam)', '7 (tujuh)', '8 (delapan)', '9 (sembilan)', '10 (sepuluh)', '11 (sebelas)', '12 (dua belas)', '13 (tiga belas)', '14 (empat belas)']); // 1 (satu) - 14 (empat belas)
            // mengambil field dari tabel surat_cuti (tahun_akademik_cuti, semester_cuti, alasan_cuti)
            $table->string('tahun_akademik_cuti');
            $table->enum('semester_cuti', ['Ganjil', 'Genap']);
            $table->string('alasan_cuti');
            $table->date('tanggal_lapor');
            $table->string('tahun_akademik_aktif');
            $table->enum('semester_aktif', ['Ganjil', 'Genap']); // 1 (satu) - 14 (empat belas)
            $table->string('file_pengantar');      // path file
            $table->string('file_surat_cuti');      // path file
            $table->string('file_bukti_spp'); // path file
            $table->string('status')->default('Pending');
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
        Schema::dropIfExists('surat_ket_aktifs');
    }
};
