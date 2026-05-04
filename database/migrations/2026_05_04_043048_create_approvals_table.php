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
        Schema::create('approvals', function (Blueprint $table) {
            $table->id();
            $table->string('module'); // Contoh: 'Product' atau 'Order'
            $table->unsignedBigInteger('reference_id'); // ID data yang mau di-approve
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('requested_by')->constrained('users'); // Siapa yang buat data
            $table->foreignId('approved_by')->nullable()->constrained('users'); // Siapa yang approve
            $table->timestamp('approved_at')->nullable();
            $table->text('notes')->nullable(); // Alasan reject atau catatan tambahan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approvals');
    }
};
