<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function index(Request $request)
    {
        $directItem = null;
        if ($request->has('product_id')) {
            $product = Product::find($request->product_id);
            if ($product) {
                $directItem = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'qty' => 1,
                    'theme' => $product->theme,
                ];
            }
        }
        return view('checkout.index', compact('directItem'));
    }

    public function directCheckout($id)
    {
        return redirect()->route('checkout', ['product_id' => $id]);
    }

    public function process(Request $request)
    {
        $fullAddress = $request->street_address . ', ' . $request->city . ' ' . $request->postal_code;

        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $request->total,
            'total_price' => $request->total,
            'status' => 'pending',
            'shipping_address' => $fullAddress,
            'shipping' => $request->shipping,
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => 'ORDER-' . $order->id . '-' . time(),
                'gross_amount' => $order->total,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);

            $productId = $request->input('product_id');

            return redirect()->route('checkout.payment', [
                'id' => $order->id,
                'product_id' => $productId
            ]);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function payment($id, Request $request)
    {
        $order = Order::findOrFail($id);
        $items = [];

        if ($request->has('product_id') && $request->product_id != null) {
            $product = Product::find($request->product_id);
            if ($product) {
                $items = [
                    [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'qty' => 1,
                        'theme' => $product->theme,
                    ]
                ];
            }
        } else {
            $items = session('checkout_items', []);
        }

        return view('checkout.payment', compact('order', 'items'));
    }

    // METHOD UNTUK HALAMAN SUKSES
    public function success($id)
    {
        $order = Order::findOrFail($id);
        return view('checkout.success', ['order_id' => $order->id]);
    }

    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $order = Order::findOrFail($id);

        if ($request->hasFile('payment_proof')) {
            if ($order->payment_proof) {
                Storage::disk('public')->delete($order->payment_proof);
            }
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');
            $order->update([
                'payment_proof' => $path,
                'status' => 'pending'
            ]);
        }

        return back()->with('success', 'Bukti pembayaran berhasil diunggah!');
    }
}
