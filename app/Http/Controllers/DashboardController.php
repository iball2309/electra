<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Dashboard Penjual
    public function seller()
    {
        $user = Auth::user();

        // Menghitung total produk milik penjual
        $totalProducts = Product::where('user_id', $user->id)
            ->count();

        // Menghitung total stok produk
        $totalStock = Product::where('user_id', $user->id)
            ->sum('stock');

        // Menghitung total pesanan yang berisi produk penjual
        $totalOrders = Order::whereHas('items.product', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();

        // Menampilkan 5 produk terbaru
        $latestProducts = Product::where('user_id', $user->id)
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('seller.dashboard', compact(
            'totalProducts',
            'totalStock',
            'totalOrders',
            'latestProducts'
        ));
    }

    // Dashboard Pembeli
    public function buyer()
    {
        $user = Auth::user();

        // Menghitung jumlah pesanan pembeli
        $totalOrders = Order::where('user_id', $user->id)
            ->count();

        // Menghitung produk dalam keranjang
        $cart = Cart::with('items')
            ->where('user_id', $user->id)
            ->first();

        $totalCartItems = $cart
            ? $cart->items->sum('quantity')
            : 0;

        // Menampilkan 5 pesanan terbaru
        $latestOrders = Order::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('buyer.dashboard', compact(
            'totalOrders',
            'totalCartItems',
            'latestOrders'
        ));
    }

}
