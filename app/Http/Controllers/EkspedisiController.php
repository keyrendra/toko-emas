<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class EkspedisiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD — Daftar order diproses & dikirim
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $orders = Order::with(['user', 'items', 'province', 'regency'])
            ->whereIn('status', ['diproses', 'dikirim'])
            ->latest()
            ->get();

        return view('ekspedisi.orders', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL ORDER
    |--------------------------------------------------------------------------
    */
    public function show(Order $order)
    {
        // Ekspedisi hanya boleh lihat order yang relevan
        if (!in_array($order->status, ['diproses', 'dikirim', 'selesai'])) {
            abort(403, 'Pesanan tidak tersedia untuk ekspedisi.');
        }

        $order->load(['user', 'items', 'province', 'regency']);

        return view('ekspedisi.detail', compact('order'));
    }

    /*
    |--------------------------------------------------------------------------
    | KIRIM — Input resi, status diproses → dikirim
    |--------------------------------------------------------------------------
    */
    public function kirim(Request $request, Order $order)
    {
        if ($order->status !== 'diproses') {
            return back()->with('error', 'Pesanan belum siap dikirim. Status harus "diproses".');
        }

        $request->validate([
            'resi' => 'required|string|max:100'
        ]);

        $order->update([
            'resi'   => $request->resi,
            'status' => 'dikirim',
        ]);

        return back()->with('success', 'Pesanan berhasil dikirim! No. Resi: ' . $request->resi);
    }

    /*
    |--------------------------------------------------------------------------
    | SELESAI — status dikirim → selesai
    |--------------------------------------------------------------------------
    */
    public function selesai(Order $order)
    {
        if ($order->status !== 'dikirim') {
            return back()->with('error', 'Pesanan belum dikirim.');
        }

        $order->update(['status' => 'selesai']);

        return back()->with('success', 'Pesanan ditandai selesai.');
    }
}