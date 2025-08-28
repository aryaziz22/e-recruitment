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
        Schema::create('g_companys', function (Blueprint $table) {
            $table->id('id')->primary();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('nppkp', 100)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('npwp', 20)->nullable();
            $table->string('website')->nullable();
            $table->text('address')->nullable();
            $table->string('doc_header')->nullable();
            $table->string('doc_footer')->nullable();
            $table->string('logo')->nullable();
            $table->foreignId('g_holding_id')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_companys');
    }
};
