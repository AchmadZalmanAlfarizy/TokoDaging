<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // TAMPILKAN CART
    public function index()
    {
        $userId = Auth::id();

        $cartItems = Cart::where('user_id', $userId)->get();

        $grandTotal = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        return view('cart', compact('cartItems', 'grandTotal'));
    }

    // ADD TO CART (kalau kamu sudah buat sebelumnya, tidak perlu diubah)
    public function add(Request $request, Product $product)
    {
        $userId = Auth::id();
        $quantity = $request->input('quantity', 1);

        $cartItem = Cart::where('user_id', $userId)
            ->where('name', $product->name)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id'  => $userId,
                'name'     => $product->name,
                'price'    => $product->price,
                'quantity' => $quantity,
                'image'    => $product->image,
            ]);
        }

        return redirect()->back()->with('message', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // UPDATE QUANTITY
    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'cart_quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->quantity = $request->cart_quantity;
        $cart->save();

        return redirect()->route('cart')->with('message', 'Keranjang berhasil di update!');
    }

    // HAPUS SATU ITEM
    public function remove(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();

        return redirect()->route('cart')->with('message', 'Produk dihapus dari keranjang!');
    }

    // HAPUS SEMUA ITEM USER
    public function clear()
    {
        $userId = Auth::id();

        Cart::where('user_id', $userId)->delete();

        return redirect()->route('cart')->with('message', 'Semua produk dihapus dari keranjang!');
    }
}
