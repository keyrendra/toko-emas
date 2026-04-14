<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index()
    {
        $produkPilihan = Product::with('category')
                        ->latest()
                        ->take(3)
                        ->get();
        
        return view('welcome', compact('produkPilihan'));
    }
}