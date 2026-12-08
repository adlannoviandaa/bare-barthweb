<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class MidtransController extends Controller
{
    public function callback(Request $request)
    {
        $serverKey = env('MIDTRANS_SERVER_KEY');

        // Validasi Keamanan (Pastikan request benar-benar dari Midtrans)
        $hashed = hash("sha512", $request->order_id.$request->status_code.$request->gross_amount.$serverKey);

        if ($hashed == $request->signature_key) {
            // Cari order berdasarkan order_id dari Midtrans (ORDER-9-123456)
            // Kita pecah string untuk mengambil ID aslinya (9)
            $orderIdParts = explode('-', $request->order_id);
            $orderId = $orderIdParts[1] ?? null;

            if($orderId) {
                $order = Order::find($orderId);

                if($order) {
                    // Jika pembayaran sukses
                    if($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                        $order->update(['status' => 'success']);
                    }
                    // Jika pending atau gagal
                    elseif($request->transaction_status == 'pending') {
                        $order->update(['status' => 'pending']);
                    } elseif(in_array($request->transaction_status, ['deny', 'expire', 'cancel'])) {
                        $order->update(['status' => 'failed']);
                    }
                }
            }
        }

        return response()->json(['status' => 'success']);
    }
}
