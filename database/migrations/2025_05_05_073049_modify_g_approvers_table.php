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
        Schema::table('g_approvers', function(Blueprint $table){
            $table->renameColumn('module', 'g_module_id');
            $table->renameColumn('column_name', 'g_user_id');
            $table->renameColumn('value', 'g_role_id');
            $table->char('g_module_id', 26)->change();
            $table->char('g_user_id', 26)->nullable()->change();
            $table->char('g_role_id', 26)->nullable()->change();
            $table->dropColumn('value_name');
            $table->char('doc_id', 26)->change();
            $table->dropSoftDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('g_approvers', function(Blueprint $table){
            $table->renameColumn('g_module_id', 'module');
            $table->renameColumn('g_user_id', 'column_name');
            $table->renameColumn('g_role_id', 'value');
            $table->string('value_name', 100);
            $table->string('module', 100)->change();
            $table->string('column_name', 100)->change();
            $table->string('value', 100)->change();
            $table->integer('doc_id')->change();
            $table->softDeletes();
        });
    }
};
