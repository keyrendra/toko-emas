<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EkspedisiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReviewController;

use App\Models\District;
use App\Models\Village;
use App\Models\Regency;

/*
|--------------------------------------------------------------------------
| PUBLIC AREA
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [ProductController::class, 'home'])->name('home');

// Route untuk user menyelesaikan pesanan sendiri
Route::patch('/orders/{order}/complete', [OrderController::class, 'complete'])->name('orders.complete');

// Tambahkan route ini untuk AJAX Ongkir
Route::post('/calculate-shipping', [CartController::class, 'calculateShipping'])->name('calculate.shipping');

// Shop
Route::get('/shop', [CustomerController::class, 'index'])->name('shop.index');
Route::get('/shop/{product}', [CustomerController::class, 'show'])->name('shop.show');


/*
|--------------------------------------------------------------------------
| AJAX INDONESIA REGION
|--------------------------------------------------------------------------
*/

Route::get('/get-regencies', function (Request $request) {
    return Regency::where('province_id', $request->province_id)->get();
})->name('get.regencies');

Route::get('/get-districts', function (Request $request) {
    return District::where('regency_id', $request->regency_id)->get();
})->name('get.districts');

Route::get('/get-villages', function (Request $request) {
    return Village::where('district_id', $request->district_id)->get();
})->name('get.villages');


/*
|--------------------------------------------------------------------------
| AUTH AREA (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | TERMINAL DASHBOARD (PENGATUR LALU LINTAS ROLE)
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;
        
        // Cek Role lalu lempar ke jalurnya masing-masing
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'ekspedisi') {
            return redirect()->route('ekspedisi.orders');
        } else {
            return app(DashboardController::class)->userDashboard();
        }
    })->name('dashboard');


    // Update Status Pembayaran via Midtrans
    Route::post('/payment/update-status', function (Request $request) {
        $order = \App\Models\Order::find($request->order_id);
     
        if ($order && $order->user_id === auth()->id()) {
            $order->update(['status' => $request->status]);
        }
     
        return response()->json(['ok' => true]);
    })->name('payment.updateStatus');


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile','edit')->name('profile.edit');
        Route::patch('/profile','update')->name('profile.update');
        Route::delete('/profile','destroy')->name('profile.destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | PRODUCT VIEW (USER)
    |--------------------------------------------------------------------------
    */
    Route::resource('products', ProductController::class)->only(['index','show']);


    /*
    |--------------------------------------------------------------------------
    | ORDER RESOURCE
    |--------------------------------------------------------------------------
    */
    Route::resource('orders', OrderController::class);


    /*
    |--------------------------------------------------------------------------
    | ORDER ACTION
    |--------------------------------------------------------------------------
    */
    // User konfirmasi barang diterima
    Route::post('/orders/{order}/confirm', [OrderController::class,'confirm'])->name('orders.confirm');
    
    // User review produk
    Route::post('/orders/{order}/review', [OrderController::class,'storeReview'])->name('orders.review');
    
    // Admin konfirmasi pembayaran (pending → dibayar)
    Route::patch('/orders/{order}/confirm-payment', [OrderController::class,'confirmPayment'])->name('orders.confirmPayment');
    
    // Admin proses pesanan (dibayar → diproses)
    Route::patch('/orders/{order}/process', [OrderController::class,'process'])->name('orders.process');


    /*
    |--------------------------------------------------------------------------
    | USER AREA (KHUSUS ROLE USER)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:user')->group(function () {
        Route::get('/cart',[CartController::class,'index'])->name('cart.index');
        Route::post('/cart/add/{product}',[CartController::class,'add'])->name('cart.add');
        Route::delete('/cart/remove/{id}',[CartController::class,'remove'])->name('cart.remove');
        Route::post('/checkout',[OrderController::class,'checkout'])->name('checkout');
        Route::patch('/orders/{order}/cancel', [OrderController::class,'cancel'])->name('orders.cancel');
        
        // Review
        Route::post('/orders/{order}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | ADMIN AREA (KHUSUS ROLE ADMIN)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            // Ini rute khusus Admin Dashboard
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            Route::resource('products',ProductController::class)->except(['index','show']);
            Route::post('/products/{product}/stock', [ProductController::class,'addStock'])->name('products.stock');
            Route::resource('categories',CategoryController::class);
            Route::post('/update-gold-price', [DashboardController::class,'updateGoldPrice'])->name('update.gold');
        });


    /*
    |--------------------------------------------------------------------------
    | EKSPEDISI AREA (KHUSUS ROLE EKSPEDISI)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:ekspedisi')
        ->prefix('ekspedisi')
        ->name('ekspedisi.')
        ->group(function () {
            Route::get('/orders', [EkspedisiController::class, 'index'])->name('orders');
            Route::get('/orders/{order}', [EkspedisiController::class, 'show'])->name('show');
            Route::post('/kirim/{order}', [EkspedisiController::class, 'kirim'])->name('kirim');
            Route::post('/selesai/{order}', [EkspedisiController::class, 'selesai'])->name('selesai');
        });

});


/*
|--------------------------------------------------------------------------
| MIDTRANS PAYMENT RESULT PAGE
|--------------------------------------------------------------------------
*/

Route::get('/payment-success', function () {
    return view('payment.success');
})->name('payment.success');

Route::get('/payment-pending', function () {
    return view('payment.pending');
})->name('payment.pending');

Route::get('/payment-failed', function () {
    return view('payment.failed');
})->name('payment.failed');


require __DIR__.'/auth.php';