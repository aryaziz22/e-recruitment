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
        Schema::create('g_approvers', function (Blueprint $table) {
            $table->id('id')->primary();
            $table->string('module', 100);
            $table->integer('doc_id');
            $table->string('column_name',100);
            $table->string('value',100);
            $table->string('value_name',100);
            $table->integer('apv_level');
            $table->integer('max_level');
            $table->foreignId('g_company_id')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_approvers');
    }
};
