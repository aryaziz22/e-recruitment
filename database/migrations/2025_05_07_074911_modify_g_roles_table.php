<?php

use App\Models\General\Company;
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
        Schema::table('g_roles', function(Blueprint $table){
            $table->foreignUlid('g_company_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('g_roles', function(Blueprint $table){
            $table->dropColumn('g_company_id');
        });
    }
};
