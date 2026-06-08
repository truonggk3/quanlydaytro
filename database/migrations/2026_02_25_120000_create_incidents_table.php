<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();

            // Người thuê gửi sự cố
            $table->unsignedBigInteger('tenant_id')->nullable();

            // Phòng xảy ra sự cố
            $table->unsignedBigInteger('room_id')->nullable();

            // Tiêu đề sự cố
            $table->string('title')->nullable();

            // Nội dung mô tả sự cố
            $table->text('description')->nullable();

            // Ảnh minh họa nếu có
            $table->string('image')->nullable();

            // Trạng thái: pending, processing, resolved, cancelled
            $table->string('status')->default('pending');

            // Phản hồi của chủ trọ/quản lý
            $table->text('response')->nullable();

            $table->timestamps();

            $table->foreign('tenant_id')
                ->references('id')
                ->on('tenants')
                ->onDelete('set null');

            $table->foreign('room_id')
                ->references('id')
                ->on('rooms')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};