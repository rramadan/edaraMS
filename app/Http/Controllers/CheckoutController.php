<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shop;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index($shopSlug)
    {
        $shop = Shop::where('slug', $shopSlug)->firstOrFail();
        $cart = $this->getCart($shop);

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('online-store.home', $shop->slug)->with('error', 'سلة التسوق فارغة');
        }

        return view('online-store.checkout', compact('shop', 'cart'));
    }

    public function store(Request $request, $shopSlug)
    {
        $shop = Shop::where('slug', $shopSlug)->firstOrFail();
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email',
            'customer_address' => 'required|string',
            'payment_method' => 'required|in:cash,card,online',
            'notes' => 'nullable|string',
        ]);

        $cart = $this->getCart($shop);
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('online-store.home', $shop->slug)->with('error', 'سلة التسوق فارغة');
        }

        $order = DB::transaction(function () use ($request, $shop, $cart) {
            // Create or find customer
            $customer = Customer::firstOrCreate(
                ['phone' => $request->customer_phone, 'shop_id' => $shop->id],
                [
                    'name' => $request->customer_name,
                    'email' => $request->customer_email,
                    'address' => $request->customer_address,
                    'balance' => 0,
                ]
            );

            // Create order
            $order = Order::create([
                'order_number' => 'ORD-' . Str::upper(Str::random(8)),
                'shop_id' => $shop->id,
                'customer_id' => $customer->id,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_email' => $request->customer_email,
                'customer_address' => $request->customer_address,
                'total' => $cart->items->sum(function ($item) {
                    return $item->quantity * $item->price;
                }),
                'payment_method' => $request->payment_method,
                'status' => 'pending',
                'notes' => $request->notes,
            ]);

            // Create order items and update inventory
            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'inventory_id' => $cartItem->inventory_id,
                    'product_name' => $cartItem->inventory->product_name,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                    'total' => $cartItem->quantity * $cartItem->price,
                ]);

                // Update inventory quantity
                $cartItem->inventory->decrement('quantity', $cartItem->quantity);
            }

            // Clear cart
            $cart->items()->delete();
            $cart->delete();

            return $order;
        });

        // Store order in session for success page
        Session::put('last_order', $order);

        return redirect()->route('online-store.order.success', $shop->slug);
    }

    public function success($shopSlug)
    {
        $shop = Shop::where('slug', $shopSlug)->firstOrFail();
        $order = Session::get('last_order');
        if (!$order) {
            return redirect()->route('online-store.home', $shop->slug);
        }

        $order->load('items.inventory');

        return view('online-store.order-success', compact('shop', 'order'));
    }

    public function track(Request $request, $shopSlug)
    {
        $shop = Shop::where('slug', $shopSlug)->firstOrFail();
        $order = null;

        if ($request->filled('order_number')) {
            $order = Order::where('order_number', $request->order_number)
                ->where('shop_id', $shop->id)
                ->first();
        }

        return view('online-store.track-order', compact('shop', 'order'));
    }

    private function getCart(Shop $shop)
    {
        $sessionId = Session::getId();
        $userId = auth()->id();

        $query = Cart::where('shop_id', $shop->id)
            ->with('items.inventory');

        if ($userId) {
            $query->where(function ($q) use ($sessionId, $userId) {
                $q->where('user_id', $userId)
                  ->orWhere('session_id', $sessionId);
            });
        } else {
            $query->where('session_id', $sessionId);
        }

        return $query->first();
    }
}
