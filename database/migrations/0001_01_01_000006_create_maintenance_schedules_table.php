<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_schedules', function (Blueprint $table) {
            $table->id();

            // Phương tiện cần bảo dưỡng
            $table->foreignId('vehicle_id')
                ->constrained('vehicles')
                ->onDelete('cascade');

            // Thông tin bảo dưỡng
            $table->string('title', 250);
            $table->text('description')->nullable();

            // Ngày dự kiến và ngày hoàn thành
            $table->date('scheduled_date');
            $table->date('completed_date')->nullable();

            // Số km hiện tại của phương tiện
            $table->unsignedInteger('odometer')->nullable();

            // Trạng thái bảo dưỡng
            $table->string('status')->default('pending');

            // Chi phí dự kiến và chi phí thực tế
            $table->unsignedInteger('estimated_cost')->nullable();
            $table->unsignedInteger('actual_cost')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_schedules');
    }
};
