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
        Schema::create('g_approval_lines', function (Blueprint $table) {
            $table->id('id');
            $table->foreignId('g_approval_id');
            $table->string('name');
            $table->integer('order_no');
            $table->primary(['id', 'g_approval_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_approval_lines');
    }
};
