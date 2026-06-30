<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function verifyPayment($id)
    {
        $order = Order::findOrFail($id);

        if ($order->payment_status !== 'pending') {
            return redirect()->back()->with('error', 'Pesanan ini tidak dapat diverifikasi karena status pembayarannya sudah ' . $order->payment_status);
        }

        $order->update([
            'payment_status' => 'paid',
            'status' => 'diproses'
        ]);

        return redirect()->back()->with('success', 'Pembayaran berhasil diverifikasi. Pesanan kini sedang diproses.');
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->payment_status !== 'paid') {
            return redirect()->back()->with('error', 'Tidak dapat memperbarui status pengiriman karena pembayaran belum lunas.');
        }

        $request->validate([
            'status' => 'required|in:diproses,dikirim,selesai'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status pengiriman berhasil diperbarui menjadi ' . $request->status);
    }
}