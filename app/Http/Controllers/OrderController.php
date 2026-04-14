<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class OrderController extends Controller
{

    // =======================
    // CHECKOUT — Simpan Order + Midtrans
    // =======================

    public function complete(Order $order)
{
    // Cek agar hanya pemilik pesanan yang bisa klik selesai
    if (auth()->id() !== $order->user_id) {
        abort(403);
    }

    $order->update(['status' => 'selesai']);

    return redirect()->back()->with('success', 'Terima kasih! Pesanan dinyatakan selesai.');
}

public function checkout(Request $request)
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return back()->with('error', 'Keranjang belanja kosong!');
    }

    // 1. Validasi input alamat + Ongkir & Jarak
    $request->validate([
        'phone'          => 'required|string',
        'postcode'       => 'nullable|string',
        'province_id'    => 'required',
        'regency_id'     => 'required',
        'district_id'    => 'required',
        'village_id'     => 'required',
        'address_detail' => 'required|string',
        'shipping_cost'  => 'required|numeric', // Tambahan
        'distance'       => 'required|numeric', // Tambahan
    ]);

    // 2. Hitung total produk
    $subtotal = 0;
    foreach ($cart as $item) {
        $subtotal += $item['harga'] * $item['qty'];
    }

    // Total Akhir = Subtotal Produk + Ongkos Kirim
    $grandTotal = $subtotal + $request->shipping_cost;

    \DB::beginTransaction();

    try {
        // 3. Simpan Order ke database (Sertakan shipping_cost & distance)
        $order = \App\Models\Order::create([
            'user_id'        => \Auth::id(),
            'total'          => $grandTotal, // Total yang sudah ditambah ongkir
            'shipping_cost'  => $request->shipping_cost,
            'distance'       => $request->distance,
            'status'         => 'pending',
            'phone'          => $request->phone,
            'postcode'       => $request->postcode,
            'province_id'    => $request->province_id,
            'regency_id'     => $request->regency_id,
            'district_id'    => $request->district_id,
            'village_id'     => $request->village_id,
            'address_detail' => $request->address_detail,
        ]);

        // 4. Simpan setiap item ke order_items + kurangi stok
        foreach ($cart as $productId => $item) {
            \App\Models\OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $productId,
                'product_name' => $item['nama'],
                'price'        => $item['harga'],
                'qty'          => $item['qty'],
                'subtotal'     => $item['harga'] * $item['qty'],
            ]);

            $product = \App\Models\Product::find($productId);
            if ($product) {
                $product->decrement('stok', $item['qty']);
            }
        }

        \DB::commit();

        // 5. Konfigurasi Midtrans
        \Midtrans\Config::$serverKey    = config('services.midtrans.serverKey');
        \Midtrans\Config::$isProduction = config('services.midtrans.isProduction');
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;

        $itemDetails = [];
        foreach ($cart as $item) {
            $itemDetails[] = [
                'id'       => 'PRD-' . $item['product_id'],
                'price'    => (int) $item['harga'],
                'quantity' => (int) $item['qty'],
                'name'     => substr($item['nama'], 0, 50),
            ];
        }

        // Tambahkan Ongkos Kirim sebagai item detail agar total di Midtrans Balance
        $itemDetails[] = [
            'id'       => 'SHIPPING',
            'price'    => (int) $request->shipping_cost,
            'quantity' => 1,
            'name'     => 'Biaya Pengiriman (' . $request->distance . ' km)',
        ];

        $params = [
            'transaction_details' => [
                'order_id'     => 'ORD-' . $order->id . '-' . time(),
                'gross_amount' => (int) $grandTotal,
            ],
            'customer_details' => [
                'first_name' => \Auth::user()->name,
                'email'      => \Auth::user()->email,
                'phone'      => $request->phone,
            ],
            'item_details' => $itemDetails,
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        // 6. Kosongkan keranjang
        session()->forget('cart');

        return view('cart.payment', compact('snapToken', 'order'));

    } catch (\Exception $e) {
        \DB::rollBack();
        return back()->with('error', 'Gagal membuat pesanan: ' . $e->getMessage());
    }
}


    // =======================
    // LIST ORDER
    // =======================

    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $orders = Order::with('user')->latest()->paginate(10);
        } elseif ($user->role === 'ekspedisi') {
            $orders = Order::with('user')
                ->whereIn('status', ['diproses', 'dikirim'])
                ->latest()->paginate(10);
        } else {
            $orders = Order::where('user_id', Auth::id())->latest()->paginate(10);
        }

        return view('orders.index', compact('orders'));
    }


    public function show(Order $order)
    {
        $user = Auth::user();

        if ($user->role === 'user' && $order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items', 'user');

        return view('orders.show', compact('order'));
    }


    public function edit(Order $order)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('orders.edit', compact('order'));
    }


    public function update(Request $request, Order $order)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,dibayar,diproses,dikirim,selesai,dibatalkan',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()
            ->route('orders.index')
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }


    public function destroy(Order $order)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        DB::beginTransaction();
        try {
            $order->items()->delete();
            $order->delete();
            DB::commit();

            return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus pesanan.');
        }
    }


    // =======================
    // USER CANCEL — hanya saat 'pending'
    // =======================

    public function cancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan tidak bisa dibatalkan karena sudah diproses.');
        }

        DB::beginTransaction();
        try {
            foreach ($order->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->increment('stok', $item->qty);
                }
            }

            $order->update(['status' => 'dibatalkan']);
            DB::commit();

            return back()->with('success', 'Pesanan berhasil dibatalkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan pesanan.');
        }
    }


    // =======================
    // ADMIN: Konfirmasi Pembayaran
    // pending → dibayar
    // =======================

    public function confirmPayment(Order $order)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan tidak dalam status pending.');
        }

        $order->update(['status' => 'dibayar']);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }


    // =======================
    // ADMIN: Proses → siap ke ekspedisi
    // dibayar → diproses
    // =======================

    public function process(Order $order)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($order->status !== 'dibayar') {
            return back()->with('error', 'Pesanan belum dikonfirmasi pembayarannya.');
        }

        $order->update(['status' => 'diproses']);

        return back()->with('success', 'Pesanan diproses dan siap dikirim ke ekspedisi.');
    }


    // =======================
    // USER: Konfirmasi Terima
    // dikirim → selesai
    // =======================

    public function confirm(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'dikirim') {
            return back()->with('error', 'Pesanan belum bisa dikonfirmasi.');
        }

        $order->update(['status' => 'selesai']);

        return back()->with('success', 'Pesanan berhasil dikonfirmasi. Terima kasih!');
    }


    // =======================
    // REVIEW PRODUK
    // =======================

    public function storeReview(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'selesai') {
            return back()->with('error', 'Pesanan belum selesai.');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:500',
        ]);

        $exists = \App\Models\Review::where([
            'user_id'    => Auth::id(),
            'product_id' => $request->product_id,
            'order_id'   => $order->id,
        ])->exists();

        if ($exists) {
            return back()->with('error', 'Produk sudah direview.');
        }

        \App\Models\Review::create([
            'user_id'    => Auth::id(),
            'product_id' => $request->product_id,
            'order_id'   => $order->id,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
        ]);

        return back()->with('success', 'Ulasan berhasil dikirim. Terima kasih!');
    }
}