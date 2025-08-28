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
        Schema::create('g_approval_line_details', function (Blueprint $table) {
            $table->unsignedBigInteger('id');
            $table->foreignId('g_approval_line_id');
            $table->foreignId('g_approval_id');
            $table->string('column_name', 100);
            $table->string('type', 100);
            $table->integer('line_no');
            $table->string('value', 100)->nullable();
            $table->string('value_name', 100)->nullable();
            $table->primary(['g_approval_id', 'g_approval_line_id', 'id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_approval_line_details');
    }
};
