<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Ambil semua order milik user login, urutkan terbaru dulu
        $orders = Order::where('user_id', $userId)
            ->orderByDesc('id')
            ->get();

        return view('orders', compact('orders'));
    }
}
