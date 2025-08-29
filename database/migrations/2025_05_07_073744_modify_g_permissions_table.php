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
        Schema::table('g_permissions', function(Blueprint $table){
            $table->string('parent_menu')->nullable();
            $table->string('menu_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('g_permissions', function(Blueprint $table){
            $table->dropColumn('parent_menu');
            $table->dropColumn('menu_name');
        });
    }
};
