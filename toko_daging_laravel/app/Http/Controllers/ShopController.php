<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    // ========================
    // HALAMAN SHOP
    // ========================
    public function index()
    {
        // di PHP lama: SELECT * FROM `products`
        $products = Product::all();

        return view('shop', compact('products'));
    }

    // ========================
    // HALAMAN SEARCH (GANTI search_page.php)
    // ========================
    public function search(Request $request)
    {
        $products = collect(); // default kosong

        if ($request->filled('search')) {
            $keyword = $request->search;

            // di PHP lama:
            // SELECT * FROM products WHERE name LIKE '%keyword%'
            $products = Product::where('name', 'like', '%' . $keyword . '%')
                                ->get();
        }

        return view('search', compact('products'));
    }
}
