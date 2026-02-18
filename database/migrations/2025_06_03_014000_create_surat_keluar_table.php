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
        Schema::create('surat_keluar', function (Blueprint $table) {
            $table->id();
            $table->integer('no_surat')->unique(); // Bisa di-generate otomatis, dijelaskan di controller
            $table->date('tanggal_surat');
            $table->string('kode_surat');
            $table->string('hal_surat');
            $table->string('jenis_surat')->default('Umum');
            $table->unsignedBigInteger('user_id'); // Untuk menyimpan user fakultas/departemen
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('surat_keluar');
    }
};
