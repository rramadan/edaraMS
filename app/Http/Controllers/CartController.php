<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Inventory;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index($shopSlug)
    {
        $shop = Shop::where('slug', $shopSlug)->firstOrFail();
        $cart = $this->getOrCreateCart($shop->id);

        $cartItems = $cart->items()->with('inventory')->get();

        return view('online-store.cart', compact('shop', 'cart', 'cartItems'));
    }

    public function add($shopSlug, Request $request)
    {
        $request->validate([
            'inventory_id' => 'required|exists:inventories,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $shop = Shop::where('slug', $shopSlug)->firstOrFail();
        $inventory = Inventory::where('id', $request->inventory_id)
            ->where('shop_id', $shop->id)
            ->where('is_active', true)
            ->where('quantity', '>', 0)
            ->firstOrFail();

        if ($request->quantity > $inventory->quantity) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'الكمية المطلوبة غير متوفرة'
                ]);
            }
            return back()->with('error', 'الكمية المطلوبة غير متوفرة');
        }

        $cart = $this->getOrCreateCart($shop->id);

        // Check if item already in cart
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('inventory_id', $inventory->id)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $request->quantity;
            if ($newQuantity > $inventory->quantity) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'الكمية المطلوبة تجاوز الكمية المتوفرة'
                    ]);
                }
                return back()->with('error', 'الكمية المطلوبة تجاوز الكمية المتوفرة');
            }
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'inventory_id' => $inventory->id,
                'quantity' => $request->quantity,
                'price' => $inventory->selling_price,
            ]);
        }

        $cartCount = $cart->items()->sum('quantity');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تم إضافة المنتج إلى السلة',
                'cart_count' => $cartCount
            ]);
        }

        return back()->with('success', 'تم إضافة المنتج إلى السلة');
    }

    public function update($shopSlug, Request $request)
    {
        $request->validate([
            'cart_item_id' => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $shop = Shop::where('slug', $shopSlug)->firstOrFail();
        $cartItem = CartItem::where('id', $request->cart_item_id)
            ->whereHas('cart', function ($q) use ($shop) {
                $q->where('shop_id', $shop->id);
            })
            ->with('inventory')
            ->firstOrFail();

        if ($request->quantity > $cartItem->inventory->quantity) {
            return back()->with('error', 'الكمية المطلوبة غير متوفرة');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'تم تحديث الكمية');
    }

    public function remove($shopSlug, $cartItemId)
    {
        $shop = Shop::where('slug', $shopSlug)->firstOrFail();
        $cartItem = CartItem::where('id', $cartItemId)
            ->whereHas('cart', function ($q) use ($shop) {
                $q->where('shop_id', $shop->id);
            })
            ->firstOrFail();

        $cartItem->delete();

        return back()->with('success', 'تم حذف المنتج من السلة');
    }

    public function clear($shopSlug)
    {
        $shop = Shop::where('slug', $shopSlug)->firstOrFail();
        $cart = $this->getOrCreateCart($shop->id);

        $cart->items()->delete();

        return back()->with('success', 'تم مسح السلة');
    }

    public function getOrCreateCart($shopId)
    {
        $sessionId = Session::getId();
        $userId = auth()->id();

        $cart = Cart::where('shop_id', $shopId)
            ->where(function ($q) use ($sessionId, $userId) {
                $q->where('session_id', $sessionId)
                  ->orWhere('user_id', $userId);
            })
            ->first();

        if (!$cart) {
            $cart = Cart::create([
                'session_id' => $sessionId,
                'user_id' => $userId,
                'shop_id' => $shopId,
            ]);
        }

        return $cart;
    }
}
