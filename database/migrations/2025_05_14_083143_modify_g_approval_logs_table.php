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
        Schema::table('g_approval_logs', function(Blueprint $table){
            $table->foreignUlid('g_company_id');
            $table->foreignUlid('g_role_id')->nullable();
            $table->foreignUlid('g_user_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('g_approval_logs', function(Blueprint $table){
            $table->dropColumn('g_company_id');
            $table->dropColumn('g_role_id');
        });
    }
};
