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
        Schema::create('booking_shipment_items', function (Blueprint $table) {
            $table->id();

            // Khóa ngoại trỏ về bảng bookings
            // cascadeOnDelete: Xóa booking là xóa luôn items kèm theo
            $table->foreignId('booking_shipment_id')->constrained('booking_shipments')->cascadeOnDelete();

            $table->string('name');
            $table->decimal('weight', 8, 2); // Cân nặng từng món
            $table->decimal('value', 12, 2); // Giá trị từng món
            $table->integer('quantity')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_shipment_items');
    }
};
