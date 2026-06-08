<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::create('contracts', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('room_id');
            $table->unsignedBigInteger('tenant_id');

            $table->date('start_date');
            $table->date('end_date');

            $table->double('price');
            $table->double('deposit');

            $table->text('service_note')->nullable(); // phí dịch vụ

            // File hợp đồng
            $table->string('contract_file')->nullable();

            // Trạng thái hợp đồng, cần có trước khi file alter phía sau chạy
            $table->enum('status', ['pending', 'active', 'expired', 'cancelled'])->default('pending');

            $table->timestamps();

        });
    }

    public function down()
    {
        Schema::dropIfExists('contracts');
    }
};