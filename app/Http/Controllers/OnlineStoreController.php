<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Order;
use App\Models\Shop;
use App\Models\Category;
use Illuminate\Http\Request;

class OnlineStoreController extends Controller
{
    public function home($shopSlug)
    {
        $shop = Shop::where('slug', $shopSlug)->where('is_active', true)->firstOrFail();

        $settings = $shop->online_store_settings ?? [];
        if (is_string($settings)) {
            $settings = json_decode($settings, true) ?? [];
        }

        // Check if store is active and not in maintenance mode
        if (!($settings['is_active'] ?? true)) {
            abort(403, 'المتجر غير متاح حالياً');
        }

        if ($settings['maintenance_mode'] ?? false) {
            return view('online-store.maintenance', compact('shop'));
        }

        $featuredProducts = Inventory::where('shop_id', $shop->id)
            ->where('is_active', true)
            ->where('is_online', true)
            ->where('quantity', '>', 0)
            ->orderBy('created_at', 'desc')
            ->limit(12)
            ->get();

        $categories = Category::where('shop_id', $shop->id)
            ->where('is_active', true)
            ->get();

        $cartItemCount = $this->getCartItemCount($shop->id);

        return view('online-store.home', compact('shop', 'featuredProducts', 'categories', 'cartItemCount', 'settings'));
    }

    public function category($shopSlug, $category, Request $request)
    {
        $shop = Shop::where('slug', $shopSlug)->where('is_active', true)->firstOrFail();

        $settings = $shop->online_store_settings ?? [];
        if (is_string($settings)) {
            $settings = json_decode($settings, true) ?? [];
        }

        // Check if store is active and not in maintenance mode
        if (!($settings['is_active'] ?? true)) {
            abort(403, 'المتجر غير متاح حالياً');
        }

        if ($settings['maintenance_mode'] ?? false) {
            return view('online-store.maintenance', compact('shop'));
        }

        $query = Inventory::where('shop_id', $shop->id)
            ->where('is_active', true)
            ->where('is_online', true)
            ->where('category', $category);

        // Hide out of stock products if setting is enabled
        if ($settings['hide_out_of_stock'] ?? false) {
            $query->where('quantity', '>', 0);
        }

        // Apply sorting
        $sortBy = $request->get('sort', $settings['default_product_sort'] ?? 'latest');
        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('selling_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('selling_price', 'desc');
                break;
            case 'best_selling':
                // Assuming we have a sales count field, otherwise order by created_at
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(20);

        $cartItemCount = $this->getCartItemCount($shop->id);

        return view('online-store.category', compact('shop', 'products', 'category', 'cartItemCount', 'settings', 'sortBy'));
    }

    /**
     * AJAX: return rendered HTML for products in a category (used on home page)
     */
    public function categoryAjax($shopSlug, $category, Request $request)
    {
        $shop = Shop::where('slug', $shopSlug)->where('is_active', true)->firstOrFail();

        $settings = $shop->online_store_settings ?? [];
        if (is_string($settings)) {
            $settings = json_decode($settings, true) ?? [];
        }

        // Find the category by name
        $categoryModel = Category::where('shop_id', $shop->id)
            ->where('name', $category)
            ->where('is_active', true)
            ->first();

        if (!$categoryModel) {
            return view('online-store.partials.products-list', [
                'shop' => $shop,
                'products' => collect([]),
                'settings' => $settings
            ]);
        }

        $query = Inventory::where('shop_id', $shop->id)
            ->where('category_id', $categoryModel->id)
            ->where('is_active', true)
            ->where('is_online', true);

        if ($settings['hide_out_of_stock'] ?? false) {
            $query->where('quantity', '>', 0);
        }

        $products = $query->orderBy('created_at', 'desc')->limit(48)->get();

        return view('online-store.partials.products-list', compact('shop', 'products', 'settings'));
    }

    public function product($shopSlug, $id)
    {
        $shop = Shop::where('slug', $shopSlug)->where('is_active', true)->firstOrFail();

        $product = Inventory::where('id', $id)
            ->where('shop_id', $shop->id)
            ->where('is_active', true)
            ->where('is_online', true)
            ->where('quantity', '>', 0)
            ->firstOrFail();

        $relatedProducts = Inventory::where('shop_id', $shop->id)
            ->where('is_active', true)
            ->where('is_online', true)
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->where('quantity', '>', 0)
            ->limit(4)
            ->get();

        $cartItemCount = $this->getCartItemCount($shop->id);

        return view('online-store.product', compact('shop', 'product', 'cartItemCount', 'relatedProducts'));
    }

    public function search($shopSlug, Request $request)
    {
        $shop = Shop::where('slug', $shopSlug)->where('is_active', true)->firstOrFail();

        $query = $request->get('q', '');

        $products = collect();
        if (!empty($query)) {
            $products = Inventory::where('shop_id', $shop->id)
                ->where('is_active', true)
                ->where('is_online', true)
                ->where('quantity', '>', 0)
                ->where(function ($q) use ($query) {
                    $q->where('product_name', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%")
                      ->orWhere('category', 'like', "%{$query}%");
                })
                ->paginate(20);
        }

        $cartItemCount = $this->getCartItemCount($shop->id);

        return view('online-store.search', compact('shop', 'products', 'query', 'cartItemCount'));
    }

    /**
     * Display all categories with their product counts
     */
    public function categories($shopSlug, Request $request)
    {
        $shop = Shop::where('slug', $shopSlug)->where('is_active', true)->firstOrFail();

        $settings = $shop->online_store_settings ?? [];
        if (is_string($settings)) {
            $settings = json_decode($settings, true) ?? [];
        }

        // Check if store is active and not in maintenance mode
        if (!($settings['is_active'] ?? true)) {
            abort(403, 'المتجر غير متاح حالياً');
        }

        if ($settings['maintenance_mode'] ?? false) {
            return view('online-store.maintenance', compact('shop'));
        }

        $categories = Category::where('shop_id', $shop->id)
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        $cartItemCount = $this->getCartItemCount($shop->id);

        return view('online-store.categories', compact('shop', 'categories', 'cartItemCount', 'settings'));
    }

    /**
     * AJAX: Get products for a category
     */
    public function getCategoryProducts($shopSlug, $categoryId, Request $request)
    {
        $shop = Shop::where('slug', $shopSlug)->where('is_active', true)->firstOrFail();
        $category = Category::where('id', $categoryId)
            ->where('shop_id', $shop->id)
            ->firstOrFail();

        $settings = $shop->online_store_settings ?? [];
        if (is_string($settings)) {
            $settings = json_decode($settings, true) ?? [];
        }

        // Search in Inventory by category_id
        $query = Inventory::where('shop_id', $shop->id)
            ->where('category_id', $categoryId)
            ->where('is_active', true)
            ->where('is_online', true);

        // Hide out of stock products if setting is enabled
        if ($settings['hide_out_of_stock'] ?? false) {
            $query->where('quantity', '>', 0);
        }

        // Apply sorting
        $sortBy = $request->get('sort', $settings['default_product_sort'] ?? 'latest');
        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('selling_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('selling_price', 'desc');
                break;
            case 'best_selling':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->get();

        return view('online-store.partials.products-grid', compact('shop', 'products', 'settings'));
    }

    public function dashboard()
    {
        $shop = auth()->user()->shop;

        if (!$shop) {
            abort(404, 'Shop not found');
        }

        $orders = Order::where('shop_id', $shop->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('online-store.dashboard', compact('orders', 'shop'));
    }

    public function updateOrderStatus(Order $order, Request $request)
    {
        \Log::info('Update order status request', [
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'shop_id' => auth()->user()->shop->id ?? null,
            'status' => $request->status
        ]);

        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,ready,delivered,cancelled'
        ]);

        // Ensure the order belongs to the authenticated user's shop
        if ($order->shop_id !== auth()->user()->shop->id) {
            \Log::error('Unauthorized order update', [
                'order_shop_id' => $order->shop_id,
                'user_shop_id' => auth()->user()->shop->id
            ]);
            abort(403, 'Unauthorized');
        }

        $order->update(['status' => $request->status]);

        \Log::info('Order status updated successfully', [
            'order_id' => $order->id,
            'new_status' => $request->status
        ]);

        return response()->json(['success' => true]);
    }

    public function getCartItemCount($shopId)
    {
        $cart = app(CartController::class)->getOrCreateCart($shopId);
        return $cart ? $cart->items->sum('quantity') : 0;
    }

    public function settings()
    {
        $shop = auth()->user()->shop;

        if (!$shop) {
            abort(404, 'Shop not found');
        }

        // The settings are now in a JSON column.
        // We'll use an empty array as a default if it's null.
        $settings = $shop->online_store_settings ?? [];

        return view('online-store.settings', compact('shop', 'settings'));
    }

    public function updateSettings(Request $request)
    {
        $shop = auth()->user()->shop;
    
        if (!$shop) {
            abort(404, 'Shop not found');
        }
    
        // 1. Validate all incoming data
        $validatedData = $request->validate([
            // Fields for the 'shops' table
            'store_name' => 'required|string|max:255',
            'store_slug' => 'nullable|string|max:255|unique:shops,slug,' . $shop->id,
            'store_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    
            // Fields for the 'online_store_settings' JSON column
            'is_active' => 'required|boolean',
            'maintenance_mode' => 'required|boolean',
            'store_email' => 'nullable|email|max:255',
            'store_description' => 'nullable|string|max:1000',
            'language' => 'required|in:ar,en',
            'currency' => 'required|string|max:10',
            'geo_region' => 'nullable|string|max:100',
            'minimum_order_amount' => 'required|numeric|min:0',
            'order_preparation_time' => 'nullable|string|max:255',
            'default_product_sort' => 'required|in:latest,price_asc,price_desc,best_selling',
            'hide_out_of_stock' => 'required|boolean',
            'display_price_with_tax' => 'required|boolean',
            'inventory_model' => 'required|in:unified,per_branch',
            'deduct_stock_on' => 'required|in:order_creation,payment_confirmation',
            'allow_backorders' => 'required|boolean',
            'auto_disable_on_zero_stock' => 'required|boolean',
            'enable_coupons' => 'required|boolean',
            'allow_registration' => 'required|boolean',
            'require_login_to_order' => 'required|boolean',
            'enable_otp_verification' => 'required|boolean',
            'allow_multiple_addresses' => 'required|boolean',
            'order_type_delivery' => 'required|boolean',
            'order_type_pickup' => 'required|boolean',
            'delivery_zones' => 'nullable|json',
            'allow_order_cancellation_within' => 'required|integer|min:0',
            'payment_method_cod' => 'required|boolean',
            'payment_method_card' => 'required|boolean',
            'payment_method_wallet' => 'required|boolean',
            'payment_gateways' => 'nullable|json',
            'notify_customer_on_order_creation' => 'required|boolean',
            'notify_customer_on_status_change' => 'required|boolean',
            'notify_admin_on_new_order' => 'required|boolean',
            'theme' => 'required|in:default,dark',
            'primary_color' => 'required|string|max:7',
            'product_view_layout' => 'required|in:grid,list',
            'daily_order_limit' => 'required|integer|min:0',
            'close_store_schedule' => 'nullable|json',
        ]);
    
        // 2. Update the main 'shops' table fields
        $shop->name = $validatedData['store_name'];
        $shop->slug = $validatedData['store_slug'] ?? \Illuminate\Support\Str::slug($validatedData['store_name']);
    
        if ($request->hasFile('store_logo')) {
            if ($shop->logo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($shop->logo);
            }
            $shop->logo = $request->file('store_logo')->store('logos', 'public');
        }
    
        // 3. Prepare the settings array for the JSON column
        $settingsData = $validatedData;
        unset(
            $settingsData['store_name'],
            $settingsData['store_slug'],
            $settingsData['store_logo']
        );
        
        $shop->online_store_settings = $settingsData;
        
        // 4. Save the shop model
        $shop->save();
    
        return redirect()->route('online-store.settings')->with('success', 'تم تحديث إعدادات المتجر بنجاح!');
    }
}
