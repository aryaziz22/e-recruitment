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
        Schema::create('g_approval_logs', function (Blueprint $table) {
            $table->id('id')->primary();
            $table->foreignId('g_module_id');
            $table->bigInteger('doc_id');
            $table->foreignId('g_user_id')->index();
            $table->integer('apv_level');
            $table->string('doc_status', 100);
            $table->text('note')->nullable();
            $table->timestamp('time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_approval_logs');
    }
};
