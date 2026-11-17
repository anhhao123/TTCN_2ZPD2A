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
    Schema::create('club_members', function (Blueprint $table) {
        $table->id();
        $table->foreignId('club_id')->constrained('clubs')->onDelete('cascade');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->enum('role_in_club', ['member', 'treasurer', 'vicePresident', 'president'])->default('member');
        $table->enum('join_status', ['chờ duyệt', 'đã duyệt', 'từ chối'])->default('chờ duyệt');
        $table->date('join_date')->useCurrent();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('club_members');
    }
};
