<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->foreignId('vehicle_type_id')
                ->constrained('vehicle_types')
                ->onDelete('restrict');

            $table->string('name', 150);
            $table->string('license_plate', 20)->unique();
            $table->string('brand', 100);
            $table->string('model', 100);

            $table->year('manufacture_year')->nullable();
            $table->string('color', 50)->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
