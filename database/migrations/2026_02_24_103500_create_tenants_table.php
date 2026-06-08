<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();

            // Liên kết khách thuê với tài khoản đăng nhập
            $table->unsignedBigInteger('user_id')->nullable();

            // Thông tin khách thuê
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('identity_number')->nullable();
            $table->date('birthday')->nullable();
            $table->string('gender')->nullable();
            $table->text('address')->nullable();

            // Trạng thái khách thuê
            $table->string('status')->default('active');

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};