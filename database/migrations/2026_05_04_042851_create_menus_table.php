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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama yang tampil di sidebar
            $table->string('route')->nullable(); // Nama route Laravel (misal: users.index)
            $table->string('icon')->nullable(); // Class icon (misal: fa-user)
            $table->string('permission_name')->nullable(); // Permission yang dibutuhkan (misal: view_users)
            $table->foreignId('parent_id')->nullable()->constrained('menus')->onDelete('cascade');
            $table->integer('order')->default(0); // Untuk mengurutkan menu
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
