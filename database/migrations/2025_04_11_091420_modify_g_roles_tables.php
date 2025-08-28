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
        Schema::table('g_roles', function (Blueprint $table) {
            $table->string('guard_name')->default('web');
            $table->unique(['guard_name', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('g_roles', function (Blueprint $table) {
            $table->dropColumn('guard_name');
            $table->dropUnique('g_roles_guard_name_code_unique');
        });
    }
};
