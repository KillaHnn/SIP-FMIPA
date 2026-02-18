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
        Schema::create('welcome_contents', function (Blueprint $table) {
            $table->id();
            $table->string('Judul')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('jadwal_hari')->nullable();
            $table->string('jadwal_jam')->nullable();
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
        Schema::dropIfExists('welcome_contents');
    }
};
