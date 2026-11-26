<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    // Menampilkan halaman checkout
    public function checkout()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', Auth::id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('buyer.cart')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        $total = $cart->items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('buyer.checkout', compact('cart', 'total'));
    }

    // Memproses checkout
    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => ['required', 'string', 'max:1000'],
            'payment_method' => [
                'required',
                Rule::in(['transfer_bank', 'cod']),
            ],
        ]);

        $order = DB::transaction(function () use ($validated) {

            $cart = Cart::where('user_id', Auth::id())
                ->with('items')
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                throw new \RuntimeException('Keranjang kamu masih kosong.');
            }

            $items = $cart->items;
            $total = 0;
            $orderItems = [];

            foreach ($items as $item) {
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product || $product->stock < $item->quantity) {
                    throw new \RuntimeException(
                        'Stok salah satu produk tidak mencukupi.'
                    );
                }

                $subtotal = $product->price * $item->quantity;
                $total += $subtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $subtotal,
                ];

                $product->decrement('stock', $item->quantity);
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ELC-' . strtoupper(Str::random(10)),
                'total_amount' => $total,
                'status' => 'menunggu',
                'shipping_address' => $validated['shipping_address'],
                'payment_method' => $validated['payment_method'],
            ]);

            foreach ($orderItems as $orderItem) {
                $order->items()->create($orderItem);
            }

            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('buyer.orders')
            ->with('success', 'Pesanan berhasil dibuat. Nomor pesanan: ' . $order->order_number);
    }

    // Riwayat pesanan pembeli
    public function buyerOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('buyer.orders.index', compact('orders'));
    }

    // Pesanan yang masuk untuk penjual
    public function sellerOrders()
    {
        $orders = Order::whereHas('items.product', function ($query) {
            $query->where('user_id', Auth::id());
        })
            ->with(['user', 'items.product'])
            ->latest()
            ->paginate(10);

        return view('seller.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:diproses,dikirim',
        ]);

        $hasSellerProduct = $order->items()
            ->whereHas('product', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->exists();

        abort_unless($hasSellerProduct, 403);

        // Penjual hanya boleh mengubah status sesuai urutan
        $allowedTransitions = [
            'menunggu' => ['diproses'],
            'diproses' => ['dikirim'],
        ];

        abort_unless(
            in_array(
                $validated['status'],
                $allowedTransitions[$order->status] ?? []
            ),
            422,
            'Perubahan status pesanan tidak diperbolehkan.'
        );

        $order->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }


    // DETAIL PESANAN PEMBELI
    public function buyerOrderDetail(Order $order)
    {
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            403,
            'Anda tidak memiliki akses ke pesanan ini.'
        );

        $order->load(['user', 'items.product']);

        return view('buyer.orders.show', compact('order'));
    }


    // DETAIL PESANAN PENJUAL
    public function sellerOrderDetail(Order $order)
    {
        $hasSellerProduct = $order->items()
            ->whereHas('product', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->exists();

        abort_unless(
            $hasSellerProduct,
            403,
            'Anda tidak memiliki akses ke pesanan ini.'
        );

        $order->load(['user', 'items.product']);

        $sellerItems = $order->items->filter(function ($item) {
            return $item->product
                && (int) $item->product->user_id === (int) Auth::id();
        });

        return view('seller.orders.show', compact('order', 'sellerItems'));
    }

    public function cancelOrder(Order $order)
    {
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            403
        );

        abort_unless(
            $order->status === 'menunggu',
            422,
            'Pesanan hanya dapat dibatalkan saat masih menunggu.'
        );

        \Illuminate\Support\Facades\DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== 'menunggu') {
                abort(422, 'Status pesanan sudah berubah.');
            }

            $lockedOrder->load('items');

            foreach ($lockedOrder->items as $item) {
                if ($item->product_id) {
                    $product = \App\Models\Product::whereKey($item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($product) {
                        $product->increment('stock', $item->quantity);
                    }
                }
            }

            $lockedOrder->update([
                'status' => 'dibatalkan',
            ]);
        });

        return redirect()
            ->route('buyer.orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibatalkan dan stok dikembalikan.');
    }
    public function confirmReceived(Order $order)
    {
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            403
        );

        abort_unless(
            $order->status === 'dikirim',
            422,
            'Pesanan belum berstatus dikirim.'
        );

        $order->update([
            'status' => 'selesai',
        ]);

        return redirect()
            ->route('buyer.orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dikonfirmasi selesai.');
    }

    public function invoice(Order $order)
    {
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            403,
            'Anda tidak memiliki akses ke invoice ini.'
        );

        $order->load(['user', 'items']);

        return view('buyer.orders.invoice', compact('order'));
    }
}
