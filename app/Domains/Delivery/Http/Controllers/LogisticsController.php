<?php

namespace App\Domains\Delivery\Http\Controllers;

use App\Domains\Delivery\Actions\CreateBookingAction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LogisticsController extends Controller
{
    // CÁI ĐÍCH NÍ PHẢI ĐẠT ĐƯỢC (CONTROLLER)
    public function book(Request $request, CreateBookingAction $createBookingAction)
    {
        // 1. PHA ĐỌC DỮ LIỆU (READ PHASE) - Dùng Eloquent thoải mái ở đây
        // Đếm số đơn thành công của số điện thoại này
        // $stats = $getStatsAction->execute($request->sender_phone);

        // 1. BUILDER: Xây dựng yêu cầu gửi hàng phức tạp
        // $shipmentContext = ShipmentContext::make()
        //     ->from('District 1, HCMC')
        //     ->to('District 3, HCMC')
        //     ->item('Macbook Pro M3', 2.5, 30000000) // Tên, Kg, Giá trị
        //     ->withInsurance() // Mua bảo hiểm
        //     ->cod(500000)     // Thu hộ
        //     ->isFragile()     // Hàng dễ vỡ
        //     ->preferredCarrier('BEST_PRICE')
        //     ->withCustomerStats($stats['booking_count']); // Chiến thuật chọn hãng: Rẻ nhất

        // 2. PIPELINE: Đẩy cái yêu cầu đó qua băng chuyền xử lý
        // $booking = Pipeline::send($shipmentContext)
        //     ->through([
        //         FindBestCarrier::class, // Dùng MANAGER để chọn hãng ngon nhất
        //         PersistBooking::class,
        //     ])
        //     ->thenReturn();

        $booking = $createBookingAction->execute($request->all());

        return response()->json([
            'message' => 'Lên đơn thành công!',
            'data' => $booking
        ]);
    }
}
