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
        Schema::table('mikrotik_config', function (Blueprint $table) {
            $table->boolean('is_protected')->default(false)->after('use_radius');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mikrotik_config', function (Blueprint $table) {
            $table->dropColumn('is_protected');
        });
    }
};
