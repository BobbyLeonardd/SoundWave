<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index()
    {
        if (session()->has('direct_checkout')) {
            $cart = session()->get('direct_checkout');
            $isDirectCheckout = true;
        } else {
            $cart = session()->get('cart');
            $isDirectCheckout = false;
            
            if(empty($cart)) {
                return redirect()->route('home')->with('error', 'Keranjang masih kosong!');
            }
        }

        return view('checkout', compact('cart', 'isDirectCheckout'));
    }

    public function buyNow($id)
    {
        $product = Product::findOrFail($id);

        if ($product->stock < 1) {
            return redirect()->back()->with('error', 'Stok produk habis!');
        }

        $directCart = [
            $id => [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ]
        ];

        session()->put('direct_checkout', $directCart);

        return redirect()->route('checkout');
    }

    public function cancelBuyNow()
    {
        session()->forget('direct_checkout');
        return redirect()->route('products.index')->with('success', 'Beli langsung dibatalkan.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required',
            'destination_city_id' => 'required',
            'shipping_service' => 'required',
            'shipping_cost' => 'required|numeric|min:0',
            'payment_method' => 'required',
        ]);

        if (session()->has('direct_checkout')) {
            $cart = session()->get('direct_checkout');
            $isDirectCheckout = true;
        } else {
            $cart = session()->get('cart');
            $isDirectCheckout = false;
        }
        
        if(empty($cart)) {
             return redirect()->route('home')->with('error', 'Keranjang masih kosong!');
        }

        $totalPrice = 0;
        foreach($cart as $id => $details) {
            $totalPrice += $details['price'] * $details['quantity'];
        }

        $shippingCost = (int) $request->shipping_cost;
        $estimatedDelivery = $request->estimated_delivery
            ? Carbon::parse($request->estimated_delivery)
            : Carbon::now()->addDays(5);

        $paymentCode = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(8));

        $order = Order::create([
            'user_id' => Auth::id(),
            'invoice_number' => 'INV-' . strtoupper(Str::random(10)),
            'total_price' => $totalPrice,
            'shipping_cost' => $shippingCost,
            'grand_total' => $totalPrice + $shippingCost,
            'shipping_address' => $request->address,
            'shipping_method' => $request->shipping_service,
            'payment_method' => $request->payment_method,
            'payment_code' => $paymentCode,
            'payment_status' => 'pending',
            'payment_expired_at' => Carbon::now()->addHours(24),
            'estimated_delivery' => $estimatedDelivery,
            'status' => 'pending'
        ]);

        foreach($cart as $id => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $details['quantity'],
                'price' => $details['price']
            ]);

            $product = Product::find($id);
            if($product) {
                $product->decrement('stock', $details['quantity']);
            }
        }

        if ($isDirectCheckout) {
            session()->forget('direct_checkout');
        } else {
            session()->forget('cart');
        }

        return redirect()->route('checkout.success', $order->id);
    }

    public function success($id)
    {
        $order = Order::findOrFail($id);

        // cegah user iseng liat orderan orang lain (IDOR)
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        if ($order->payment_status == 'pending' && Carbon::now() > $order->payment_expired_at) {
            $order->update(['payment_status' => 'failed']);
        }

        return view('checkout-success', compact('order'));
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();

        foreach($orders as $order) {
            if ($order->payment_status == 'pending' && Carbon::now() > $order->payment_expired_at) {
                $order->update(['payment_status' => 'failed']);
            }
        }

        return view('customer.orders.index', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        if ($order->payment_status == 'pending' && Carbon::now() > $order->payment_expired_at) {
            $order->update(['payment_status' => 'failed']);
        }

        return view('customer.orders.show', compact('order'));
    }

    public function invoice($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        if ($order->payment_status !== 'paid') {
            return redirect()->route('customer.orders.show', $id)->with('error', 'Invoice hanya tersedia untuk pesanan yang sudah lunas.');
        }

        return view('customer.orders.invoice', compact('order'));
    }
}