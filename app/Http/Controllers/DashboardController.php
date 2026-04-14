<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth; // Tambahkan ini untuk Auth

class DashboardController extends Controller
{
    /**
     * DASHBOARD ADMIN
     */
    public function index()
    {
        $setting = Setting::first();

        $totalProducts = Product::count();
        $totalOrders   = Order::where('status', '!=', 'dibatalkan')->count();
        $totalUsers    = User::count();
        $totalIncome   = Order::whereIn('status', ['dibayar', 'diproses', 'dikirim', 'selesai'])->sum('total');

        $latestOrders  = Order::with('user')->latest()->take(5)->get();

        return view('dashboard', [
            'goldPrice'     => $setting ? $setting->gold_price : 0,
            'totalProducts' => $totalProducts,
            'totalOrders'   => $totalOrders,
            'totalUsers'    => $totalUsers,
            'totalIncome'   => $totalIncome,
            'latestOrders'  => $latestOrders,
        ]);
    }

    /**
     * UPDATE HARGA EMAS (ADMIN)
     */
    public function updateGoldPrice(Request $request)
    {
        $request->validate([
            'gold_price' => 'required|numeric|min:0'
        ]);

        Setting::updateOrCreate(
            ['id' => 1],
            ['gold_price' => $request->gold_price]
        );

        return redirect()->back()->with('success','Harga emas berhasil diupdate.');
    }

    /**
     * DASHBOARD USER
     */
public function userDashboard()
    {
        $user = Auth::user();

        // 1. Ambil data harga emas
        $setting = \App\Models\Setting::first();
        $goldPrice = $setting ? $setting->gold_price : 0;

        // 2. Hitung statistik
        $activeOrdersCount = \App\Models\Order::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'dibayar', 'diproses', 'dikirim'])
            ->count();

        $completedOrdersCount = \App\Models\Order::where('user_id', $user->id)
            ->where('status', 'selesai')
            ->count();

        // 3. Ambil 1 Pesanan paling aktif untuk fitur Tracking
        $latestActiveOrder = \App\Models\Order::with('items')
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'dibayar', 'diproses', 'dikirim'])
            ->latest()
            ->first();

        // 4. Ambil riwayat pesanan (dengan relasi items untuk menampilkan gambar/nama produk)
        $recentOrders = \App\Models\Order::with('items')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // 5. Rekomendasi Produk (mengambil dari scopeNewArrivals di model Product)
        $recommendedProducts = \App\Models\Product::newArrivals(4)->get();

        return view('dashboard.user', compact(
            'activeOrdersCount', 
            'completedOrdersCount', 
            'recentOrders',
            'latestActiveOrder',
            'recommendedProducts',
            'goldPrice'
        ));
    }
}