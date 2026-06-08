<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            // Hóa đơn thuộc hợp đồng nào
            $table->unsignedBigInteger('contract_id')->nullable();

            // Cần có vì Admin Dashboard đang thống kê hóa đơn theo năm/tháng
            $table->integer('year')->nullable();
            $table->integer('month')->nullable();

            // Ngày lập hóa đơn và hạn thanh toán
            $table->date('invoice_date')->nullable();
            $table->date('due_date')->nullable();

            // Các khoản phí
            $table->decimal('room_fee', 15, 2)->default(0);
            $table->decimal('electric_fee', 15, 2)->default(0);
            $table->decimal('water_fee', 15, 2)->default(0);
            $table->decimal('service_fee', 15, 2)->default(0);
            $table->decimal('other_fee', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);

            // File hóa đơn PDF nếu có
            $table->string('invoice_file')->nullable();

            // Trạng thái hóa đơn: unpaid, pending, paid, cancelled...
            $table->string('status')->default('unpaid');

            // Ghi chú
            $table->text('note')->nullable();

            $table->timestamps();

            $table->foreign('contract_id')
                ->references('id')
                ->on('contracts')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};