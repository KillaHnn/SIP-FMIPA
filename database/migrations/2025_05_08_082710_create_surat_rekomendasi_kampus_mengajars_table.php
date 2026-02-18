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
        Schema::create('surat_rekomendasi_kampus_mengajars', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nim');
            $table->string('no_hp');
            $table->string('email');
            $table->enum('departemen', ['Statistika', 'Geofisika dan Meteorologi', 'Biologi', 'Kimia', 'Matematika', 'Ilmu Komputer', 'Fisika', 'Biokimia']);
            $table->enum('strata', ['S1', 'S2', 'S3']); // S1, S2, S3
            $table->string('program_studi');
            $table->enum('semester', ['1 (satu)', '2 (dua)', '3 (tiga)', '4 (empat)', '5 (lima)', '6 (enam)', '7 (tujuh)', '8 (delapan)', '9 (sembilan)', '10 (sepuluh)', '11 (sebelas)', '12 (dua belas)', '13 (tiga belas)', '14 (empat belas)']); // 1 (satu) - 14 (empat belas)
            $table->integer('jumlah_sks');
            $table->decimal('ipk', 3, 2);
            $table->string('akreditasi_prodi');
            $table->string('file_pengantarDept');      // path file
            $table->string('file_surat_persetujuan');      // path file
            $table->string('file_sptjm'); // path file
            $table->string('file_transkrip_kumulatif'); // path file
            $table->string('file_keterangan_dokter'); // path file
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
        Schema::dropIfExists('surat_rekomendasi_kampus_mengajars');
    }
};
