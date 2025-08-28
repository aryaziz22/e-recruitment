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
        Schema::create('g_user_has_permissions', function (Blueprint $table) {
            $table->foreignUlid('g_permission_id');
            $table->foreignUlid('g_user_id');
            $table->string('model_type');

            $table->index(['g_user_id', 'model_type'], 'g_user_has_permissions_g_user_id_model_type_index');
            $table->primary(['g_permission_id', 'g_user_id', 'model_type'], 'g_user_has_permissionss_g_permission_id_model_type_primary');
        });

        app('cache')
            ->store(config('permission.cache.store') != 'default' ? config('permission.cache.store') : null)
            ->forget(config('permission.cache.key'));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_user_has_permissions');
    }
};
