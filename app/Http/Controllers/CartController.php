<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Menampilkan keranjang pembeli
    public function index()
    {
        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id(),
        ]);

        $cart->load('items.product');

        $total = $cart->items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('buyer.cart', compact('cart', 'total'));
    }

    // Menambahkan produk ke keranjang
    public function add(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($product->stock < $validated['quantity']) {
            return back()->with(
                'error',
                'Stok produk tidak mencukupi.'
            );
        }

        // Membuat atau mengambil keranjang pembeli
        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id(),
        ]);

        // Mencari produk yang sama di keranjang
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = $validated['quantity'];

        if ($cartItem) {
            $newQuantity += $cartItem->quantity;
        }

        if ($newQuantity > $product->stock) {
            return back()->with(
                'error',
                'Jumlah produk melebihi stok yang tersedia.'
            );
        }

        CartItem::updateOrCreate(
            [
                'cart_id' => $cart->id,
                'product_id' => $product->id,
            ],
            [
                'quantity' => $newQuantity,
            ]
        );

        return redirect()->route('buyer.cart')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah produk di keranjang
    public function update(Request $request, CartItem $cartItem)
    {
        $this->authorizeCartItem($cartItem);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = $cartItem->product;

        if ($validated['quantity'] > $product->stock) {
            return back()->with(
                'error',
                'Jumlah produk melebihi stok yang tersedia.'
            );
        }

        $cartItem->update([
            'quantity' => $validated['quantity'],
        ]);

        return redirect()->route('buyer.cart')
            ->with('success', 'Keranjang berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang
    public function remove(CartItem $cartItem)
    {
        $this->authorizeCartItem($cartItem);

        $cartItem->delete();

        return redirect()->route('buyer.cart')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    // Memastikan item keranjang milik pembeli yang login
    private function authorizeCartItem(CartItem $cartItem): void
    {
        abort_unless(
            $cartItem->cart->user_id === Auth::id(),
            403,
            'Anda tidak memiliki akses ke keranjang ini.'
        );
    }
}
