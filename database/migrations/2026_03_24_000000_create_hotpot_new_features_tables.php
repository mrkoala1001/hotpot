<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('odps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->integer('port_total')->default(8);
            $table->integer('port_used')->default(0);
            $table->text('address')->nullable();
            $table->string('status')->default('Active'); // Active, Full, Maintenance
            $table->timestamps();
        });

        Schema::create('inventory_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('inventory_categories')->onDelete('cascade');
            $table->string('name');
            $table->string('merk')->nullable();
            $table->string('mac_address')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('status')->default('Available'); // Available, In Use, Broken
            $table->string('condition')->default('New'); // New, Second
            $table->timestamps();
        });

        Schema::create('posters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->string('image_url');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('customer_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('customer_name')->nullable();
            $table->string('customer_id')->nullable(); 
            $table->string('subject');
            $table->text('description');
            $table->string('status')->default('Open'); // Open, In Progress, Resolved, Closed
            $table->string('priority')->default('Medium'); // Low, Medium, High
            $table->string('assigned_to')->nullable(); // Technician name or ID
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_tickets');
        Schema::dropIfExists('posters');
        Schema::dropIfExists('inventories');
        Schema::dropIfExists('inventory_categories');
        Schema::dropIfExists('odps');
    }
};
