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
        Schema::create('g_running_numbers', function (Blueprint $table) {
            $table->id('id')->primary();
            $table->foreignId('g_module_id');
            $table->string('format_number');
            $table->foreignId('g_company_id');
            $table->timestamps();
            $table->foreignId('created_by');
            $table->foreignId('updated_by')->nullable();
            $table->softDeletes();
            $table->unique(['g_module_id', 'g_company_id', 'deleted_at'], 'g_running_numbers_g_module_id_g_company_id_unique');
        });

        Schema::create('g_number_sequences', function (Blueprint $table) {
            $table->foreignId('g_company_id');
            $table->foreignId('g_module_id');
            $table->string('periode');
            $table->bigInteger('seq_number');
            $table->integer('is_active')->default(1);
            $table->timestamp('created_at');
            $table->foreignId('created_by');
            $table->string('param1', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_running_numbers');
        Schema::dropIfExists('g_number_sequences');
    }
};
