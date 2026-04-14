<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request; // Baris ini penting untuk membaca input
use Midtrans\Config;
use Midtrans\Snap;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        return view('cart.index', compact('cart'));
    }
public function add(Request $request, Product $product)
{
    $cart = session()->get('cart', []);

    // qty minimal 1
    $qty = max(1, (int) $request->input('qty', 1));

    // pakai harga_final jika ada
    $harga = $product->harga_final ?? $product->harga;

    if (isset($cart[$product->id])) {

        $cart[$product->id]['qty'] += $qty;

    } else {

        $cart[$product->id] = [
            'product_id' => $product->id,
            'nama'       => $product->nama,
            'harga'      => $harga,
            'gambar'     => $product->gambar,
            'qty'        => $qty
        ];
    }

    session()->put('cart', $cart);

    return back()->with('success', 'Produk berhasil ditambahkan ke keranjang');
}
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Produk dihapus');
    }
    // Tambahkan Use Order di bagian atas jika sudah buat modelnya
// use App\Models\Order; 

public function checkout(Request $request)
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return back()->with('error', 'Keranjang belanja kosong!');
    }

    $request->validate([
        'phone'          => 'required',
        'province_id'    => 'required',
        'regency_id'     => 'required',
        'district_id'    => 'required',
        'village_id'     => 'required',
        'address_detail' => 'required',
        // Validasi ongkir
        'shipping_cost'  => 'required|numeric',
        'distance'       => 'required|numeric',
    ]);

    // Hitung subtotal produk
    $subtotal = 0;
    foreach ($cart as $item) {
        $subtotal += $item['harga'] * $item['qty'];
    }

    // Ambil ongkir dari input
    $shipping_cost = $request->shipping_cost;
    $grand_total = $subtotal + $shipping_cost;

    // Simpan ke tabel Order (Pastikan Anda menggunakan Order model dari OrderController)
    /*
    $order = Order::create([
        'user_id'        => auth()->id(),
        'total'          => $grand_total,      // Simpan total keseluruhan (Subtotal + Ongkir)
        'shipping_cost'  => $shipping_cost,    // Simpan ongkir saja
        'distance'       => $request->distance,// Simpan jarak
        'status'         => 'pending',
        'phone'          => $request->phone,
        'province_id'    => $request->province_id,
        'regency_id'     => $request->regency_id,
        'district_id'    => $request->district_id,
        'village_id'     => $request->village_id,
        'address_detail' => $request->address_detail,
    ]);
    */

    session()->forget('cart');

    return redirect()->route('home')->with('success', 'Pesanan sebesar Rp ' . number_format($grand_total, 0, ',', '.') . ' berhasil diproses!');
}

public function calculateShipping(Request $request)
{
    $village_id = $request->village_id;

    // --- LOGIKA MENGHITUNG JARAK ---
    // Di sini Anda bisa memanggil Google Maps API menggunakan Lat/Lng toko ke Lat/Lng user.
    // Karena saat ini kita tidak punya data Lat/Lng di database wilayah, kita buat SIMULASI JARAK.
    
    // Simulasi jarak acak antara 2 KM sampai 25 KM
    $jarakKm = rand(2, 25); 
    
    // Atur tarif per KM (Contoh: Rp 2.000 / KM)
    $tarifPerKm = 2000;
    
    // Minimal ongkir (Contoh: Rp 10.000)
    $ongkir = max(10000, $jarakKm * $tarifPerKm);

    // Estimasi hari
    $estimasi = $jarakKm < 10 ? 'Hari ini sampai' : '1 - 2 Hari';

    return response()->json([
        'jarak' => $jarakKm,
        'ongkir' => $ongkir,
        'estimasi' => $estimasi,
        'formatted_ongkir' => number_format($ongkir, 0, ',', '.')
    ]);
}
}