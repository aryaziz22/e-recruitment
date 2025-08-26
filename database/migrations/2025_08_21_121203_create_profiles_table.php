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
        Schema::create('mm_profiles', function (Blueprint $table) {
            $table->id('id')->primary();
            $table->string('nama_depan');
            $table->string('nama_belakang');
            $table->string('negara');
            $table->string('provinsi');
            $table->string('kota');
            $table->text('alamat')->nullable();
            $table->string('kota_domisili');
            $table->text('alamat_domisili')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin');
            $table->string('email');
            $table->string('no_ktp');
            $table->string('no_hp');
            $table->foreignId('g_users_id');
            $table->text('link_gambar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
