<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Order;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // TAMPILKAN HALAMAN CHECKOUT
    public function index()
    {
        $userId = Auth::id();

        $cartItems = Cart::where('user_id', $userId)->get();

        $grandTotal = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        return view('checkout', compact('cartItems', 'grandTotal'));
    }

    // PROSES ORDER (MIRIP PHP LAMA)
    public function placeOrder(Request $request)
    {
        $userId = Auth::id();

        $cartItems = Cart::where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('checkout')->with('message', 'Keranjangmu kosong');
        }

        // validasi dasar
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'number'   => ['required', 'string', 'max:20'],
            'method'   => ['required', 'string', 'max:50'],
            'flat'     => ['required'],
            'street'   => ['required', 'string', 'max:255'],
            'city'     => ['required', 'string', 'max:100'],
            'state'    => ['required', 'string', 'max:100'],
            'country'  => ['required', 'string', 'max:100'],
            'pin_code' => ['required', 'string', 'max:20'],
        ]);

        // email kita ambil dari user login (karena di form tidak ada input email)
        $email = auth()->user()->email ?? null;

        // build address seperti versi PHP lama
        $address = sprintf(
            'flat no. %s, %s, %s, %s - %s',
            $data['flat'],
            $data['street'],
            $data['city'],
            $data['country'],
            $data['pin_code'],
        );

        $placedOn = now()->format('d-M-Y');

        // hitung total cart + list produk
        $cartTotal = 0;
        $cartProducts = [];

        foreach ($cartItems as $item) {
            $cartProducts[] = $item->name . ' (' . $item->quantity . ') ';
            $subTotal = $item->price * $item->quantity;
            $cartTotal += $subTotal;
        }

        if ($cartTotal == 0) {
            return redirect()->route('checkout')->with('message', 'Keranjangmu kosong');
        }

        $totalProducts = implode(', ', $cartProducts);

        // cek apakah pesanan yang sama sudah ada
        $existingOrder = Order::where('name', $data['name'])
            ->where('number', $data['number'])
            ->where('email', $email)
            ->where('method', $data['method'])
            ->where('address', $address)
            ->where('total_products', $totalProducts)
            ->where('total_price', $cartTotal)
            ->first();

        if ($existingOrder) {
            return redirect()->route('checkout')->with('message', 'pesanan sudah ada!');
        }

        // buat order baru
        Order::create([
            'user_id'        => $userId,
            'name'           => $data['name'],
            'number'         => $data['number'],
            'email'          => $email,
            'method'         => $data['method'],
            'address'        => $address,
            'total_products' => $totalProducts,
            'total_price'    => $cartTotal,
            'placed_on'      => $placedOn,
            'payment_status' => 'pending',
        ]);

        // kosongkan cart
        Cart::where('user_id', $userId)->delete();

        return redirect()->route('orders')->with('message', 'pesanan berhasil dibuat!');
    }
}
