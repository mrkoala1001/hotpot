<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posters', function (Blueprint $table) {
            if (!Schema::hasColumn('posters', 'type')) {
                $table->string('type')->default('banner')->after('image_url'); // banner, program, paket
            }
            if (!Schema::hasColumn('posters', 'description')) {
                $table->text('description')->nullable()->after('type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('posters', function (Blueprint $table) {
            $table->dropColumn(['type', 'description']);
        });
    }
};
