<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();

            // Mã tòa nhà / khu nhà
            $table->unsignedBigInteger('building_id')->nullable();

            // Mã phòng, ví dụ: P101, A102
            $table->string('room_code')->nullable();

            // Tên phòng nếu có
            $table->string('name')->nullable();

            // Tầng
            $table->integer('floor')->nullable();

            // Diện tích phòng
            $table->double('area')->nullable();

            // Giá thuê phòng
            $table->double('price')->default(0);

            // Tiền cọc
            $table->double('deposit')->default(0);

            // Trạng thái phòng: available, rented, maintenance...
            $table->string('status')->default('available');

            // Ghi chú / mô tả
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};