<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class customerController extends Controller
{
    public function index()
    {
        // Mengambil produk dengan pagination
        $products = Product::latest()->paginate(12);
        return view('customer.index', compact('products'));
    }

    public function show(Product $product)
    {
        // Mengambil produk terkait berdasarkan kategori
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('customer.show', compact('product', 'relatedProducts'));
    }
}