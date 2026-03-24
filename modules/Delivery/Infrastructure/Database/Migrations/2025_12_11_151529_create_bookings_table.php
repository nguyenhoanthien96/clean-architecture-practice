<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            // QUAN TRỌNG: ID của mình là String (UUID hoặc uniqid), KHÔNG PHẢI $table->id();
            $table->string('id')->primary();

            $table->string('sender');
            $table->string('receiver');

            // Cân nặng có lẻ, dùng float hoặc decimal
            $table->float('weight');

            // Enum lưu dưới DB là string
            $table->string('service_type');
            $table->string('status');

            // Tiền nong thì nên dùng decimal/double, tạm dùng float cho giống Entity
            $table->float('price')->nullable();

            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
