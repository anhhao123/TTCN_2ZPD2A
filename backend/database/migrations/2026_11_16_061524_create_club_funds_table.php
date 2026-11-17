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
    Schema::create('club_funds', function (Blueprint $table) {
        $table->id();
        $table->foreignId('club_id')->constrained('clubs')->onDelete('cascade');
        $table->enum('transaction_type', ['thu', 'chi']);
        $table->decimal('amount', 15, 2);
        $table->text('description');
        $table->string('receipt_image_url')->nullable();
        $table->foreignId('created_by')->constrained('users');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('club_funds');
    }
};
