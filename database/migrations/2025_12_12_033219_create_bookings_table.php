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
        Schema::create('booking_shipments', function (Blueprint $table) {
            $table->id();

            // Mã vận đơn (SHIP_XYZ...), nên đánh index hoặc unique để tìm cho lẹ
            $table->string('booking_code')->unique();

            // Địa chỉ
            $table->string('sender_address');
            $table->string('receiver_address');

            // Thông tin hãng vận chuyển
            $table->string('carrier'); // ghn, grab, internal...

            // Tiền nong: Dân chuyên nghiệp dùng DECIMAL, đừng dùng FLOAT (dễ sai số)
            $table->decimal('carrier_fee', 12, 2);
            $table->decimal('cod_amount', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2);

            // Các cờ (Flags)
            $table->boolean('has_insurance')->default(false);
            $table->boolean('is_fragile')->default(false);

            // Trạng thái đơn hàng
            $table->string('status')->default('PENDING'); // PENDING, COMPLETED, CANCELLED...

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_shipments');
    }
};
