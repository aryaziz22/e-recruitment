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
        Schema::create('g_user_has_roles', function (Blueprint $table) {
            $table->foreignId('g_user_id')->index();
            $table->foreignId('g_role_id')->index();
            $table->integer('is_default')->default('0');
            $table->string('model_type')->default('App\Models\General\User');

            // 6. Tambah index dan primary key baru
            $table->index(['g_role_id', 'model_type'], 'g_user_has_roles_g_role_id_model_type_index');
            $table->primary(['g_user_id', 'g_role_id', 'model_type'], 'g_user_has_roles_g_role_id_model_type_primary');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_user_has_roles');
    }
};
