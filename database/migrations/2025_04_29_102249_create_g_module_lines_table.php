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
        Schema::create('g_module_lines', function (Blueprint $table) {
            $table->id('id')->primary();
            $table->foreignId('g_module_id');
            $table->string('name');
            $table->string('table_name');
            $table->string('column_name');
            $table->string('column_reference');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_module_lines');
    }
};
