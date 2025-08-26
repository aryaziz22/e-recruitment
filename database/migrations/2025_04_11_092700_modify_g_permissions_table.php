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
        Schema::table('g_permissions', function (Blueprint $table) {
            $table->renameColumn('code', 'name');
            $table->string('name',255)->change();
            $table->string('action', 10)->nullable()->change();
            $table->string('g_menu_id')->nullable()->change();
            $table->string('guard_name')->default('web');
            $table->string('class_name')->nullable();
            $table->string('class_id')->nullable();
            $table->unique(['name', 'guard_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('g_permissions', function (Blueprint $table) {
            $table->string('name', 10)->change();
            $table->renameColumn('name', 'code');
            $table->string('action',10)->change();
            $table->string('g_menu_id')->change();
            $table->dropColumn('guard_name');
            $table->dropColumn('class_name');
            $table->dropColumn('class_id');
            $table->dropUnique('g_permissions_name_guard_name_unique');
        });
    }
};
