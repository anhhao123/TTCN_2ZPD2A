<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('club_id')->constrained('clubs')->onDelete('cascade');
            $table->string('event_name');
            $table->text('description')->nullable();
            $table->string('location');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->decimal('estimated_budget', 15, 2)->default(0);
            $table->string('criteria_category');
            $table->integer('points')->default(0); // Thêm cột điểm rèn luyện cho sự kiện
            $table->enum('approval_status', ['chờ duyệt', 'cần chỉnh sửa', 'đã duyệt', 'từ chối'])->default('chờ duyệt');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
