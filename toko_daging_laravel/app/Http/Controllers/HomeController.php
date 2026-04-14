<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // ambil 6 produk pertama (sama seperti LIMIT 6 di PHP lama)
        $products = Product::limit(6)->get();

        return view('home', compact('products'));
    }
}
