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
        Schema::create('g_approval_line_params', function (Blueprint $table) {
            $table->id(); // Primary key auto_increment
            $table->foreignId('g_approval_id');
            $table->foreignId('g_approval_line_id');
            $table->string('column_name',100);
            $table->string('type',100);
            $table->string('value',100)->nullable();
            $table->string('value_name',100)->nullable();

            // Optional: add index for lookup optimization
            $table->index(['g_approval_id', 'g_approval_line_id']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_approval_line_params');
    }
};
