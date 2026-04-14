<?php

namespace App\Http\Controllers;

    use App\Models\Product;
    use App\Models\Category;
    use App\Models\StockLog;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Storage;

    class ProductController extends Controller
    {
        /**
         * Display a listing of the resource.
         */
        public function index()
        {
            $products = Product::with('category')->latest()->paginate(12);

            return view('products.index', compact('products'));
        }

        /**
         * Show the form for creating a new resource.
         */
        public function create()
        {
            $categories = Category::all();
            return view('products.create', compact('categories'));
        }

        /**
         * Store a newly created resource in storage.
         */
        public function store(Request $request)
        {
    // Bersihkan format rupiah dulu
    $request->merge([
        'harga' => str_replace(['.', ','], '', $request->harga)
    ]);

    $request->validate([
        'nama'        => 'required|string|max:255',
        'berat'       => 'required|numeric',
        'karat'       => 'required|numeric',
        'stok'        => 'required|integer|min:0',
        'harga'       => 'required|numeric',
        'deskripsi'   => 'required',
        'category_id' => 'required|exists:categories,id',
        'gambar'      => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    $data = $request->only([
        'nama', 'berat', 'karat', 'stok',
        'harga', 'deskripsi', 'category_id'
    ]);

            if ($request->hasFile('gambar')) {
                $file = $request->file('gambar');
                $namaGambar = time() . '_' . $file->getClientOriginalName();
                
                // Simpan ke: storage/app/public/products
                $file->storeAs('products', $namaGambar, 'public');
                
                // Simpan hanya NAMA FILE saja ke database
                $data['gambar'] = $namaGambar;
            }

            Product::create($data);

            return redirect()->route('products.index')
                ->with('success', 'Produk emas baru berhasil ditambahkan!');
        }
        public function addStock(Request $request, Product $product)
    {
        $request->validate([
            'type' => 'required|in:in,out',
            'qty' => 'required|integer|min:1',
            'keterangan' => 'nullable|string'
        ]);

        // Simpan log
        StockLog::create([
            'product_id' => $product->id,
            'type' => $request->type,
            'qty' => $request->qty,
            'keterangan' => $request->keterangan,
        ]);

        // Update stok di tabel products
        if ($request->type === 'in') {
            $product->increment('stok', $request->qty);
        } else {
            $product->decrement('stok', $request->qty);
        }

        return back()->with('success', 'Stok berhasil diperbarui!');
    }

        /**
         * Display the specified resource.
         */
public function show(Product $product)
{
    // Load relasi category + reviews beserta user-nya
    $product->load(['category', 'reviews.user']);
 
    // Hitung rata-rata & total review
    $avgRating   = round($product->reviews->avg('rating') ?? 0, 1);
    $totalReview = $product->reviews->count();
 
    // Review milik user yang sedang login (untuk pre-fill form edit)
    $myReview = auth()->check()
        ? $product->reviews->firstWhere('user_id', auth()->id())
        : null;
 
    // Produk rekomendasi (kategori sama, bukan produk ini)
    $rekomendasi = Product::with('category')
                    ->where('category_id', $product->category_id)
                    ->where('id', '!=', $product->id)
                    ->latest()
                    ->take(4)
                    ->get();
 
    return view('products.show', compact(
        'product',
        'rekomendasi',
        'avgRating',
        'totalReview',
        'myReview',
    ));
}
 

        /**
         * Show the form for editing the specified resource.
         */
        public function edit(Product $product)
        {
            $categories = Category::all();
            return view('products.edit', compact('product', 'categories'));
        }

        /**
         * Update the specified resource in storage.
         */
        public function update(Request $request, Product $product)
        {
            $request->validate([
                'nama'        => 'required|string|max:255',
                'berat'       => 'required|numeric',
                'karat'       => 'required|numeric',
                'stok'        => 'required|integer|min:0',
                'harga'       => 'required|numeric',
                'deskripsi'   => 'required',
                'category_id' => 'required|exists:categories,id',
                'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);

            $data = $request->only(['nama', 'berat', 'karat', 'stok', 'harga', 'deskripsi', 'category_id']);

            // Logika Upload Gambar
            if ($request->hasFile('gambar')) {
                // 1. Hapus gambar lama jika ada
                if ($product->gambar && Storage::disk('public')->exists('products/' . $product->gambar)) {
                    Storage::disk('public')->delete('products/' . $product->gambar);
                }

                // 2. Upload gambar baru
                $file = $request->file('gambar');
                $namaGambar = time() . '_' . $file->getClientOriginalName();
                
                // Simpan ke storage/app/public/products
                $file->storeAs('products', $namaGambar, 'public');
                
                // Masukkan nama file baru ke array data
                $data['gambar'] = $namaGambar;
            }
            

            $product->update($data);

            return redirect()->route('products.index')
                ->with('success', 'Produk emas berhasil diperbarui!');
        }

        /**
         * Remove the specified resource from storage.
         */
        public function destroy(Product $product)
        {
            // Hapus file gambar dari folder storage agar tidak jadi sampah
            if ($product->gambar && Storage::disk('public')->exists('products/' . $product->gambar)) {
                Storage::disk('public')->delete('products/' . $product->gambar);
            }

            $product->delete();

            return redirect()->route('products.index')
                ->with('success', 'Produk berhasil dihapus!');
        }
        
        /**
         * Display a listing of featured products for landing page.
         */
        public function home()
        {
            // Ambil 3 produk terbaru untuk landing page
            $produkPilihan = Product::with('category')
                            ->latest()
                            ->take(3)
                            ->get();
            
            return view('welcome', compact('produkPilihan'));
        }
    }