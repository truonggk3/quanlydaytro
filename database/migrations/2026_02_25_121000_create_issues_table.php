<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('issues', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('room_id')->nullable();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('room_asset_id')->nullable();

            $table->string('title')->nullable();
            $table->text('content')->nullable();
            $table->string('image_path')->nullable();

            $table->string('status')->default('pending');
            $table->text('admin_note')->nullable();

            $table->timestamps();

            $table->foreign('room_id')
                ->references('id')
                ->on('rooms')
                ->onDelete('set null');

            $table->foreign('tenant_id')
                ->references('id')
                ->on('tenants')
                ->onDelete('set null');

            $table->foreign('room_asset_id')
                ->references('id')
                ->on('room_assets')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};