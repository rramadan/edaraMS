<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\SalesInvoiceItem;
use App\Models\SalesInvoice;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SmartAnalysisService
{
    /**
     * Get low stock products with suggested reorder quantity
     */
public function getLowStockProducts($shopId, $coverageDays = 7, $branchId = null, $categoryId = null)
    {
        $query = Inventory::query()
            ->where('shop_id', $shopId)
            ->whereColumn('quantity', '<=', 'low_stock_alert');

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }


        $products = $query->get();

        // Calculate average daily sales for each product
        $fromDate = Carbon::now()->subDays(30)->startOfDay();
        $toDate = Carbon::now()->endOfDay();
        $sales = SalesInvoiceItem::select('inventory_id', DB::raw('SUM(quantity) as total_sold'))
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->groupBy('inventory_id')
            ->pluck('total_sold', 'inventory_id');

        foreach ($products as $product) {
            $avgDailySales = isset($sales[$product->id]) ? $sales[$product->id] / 30 : 0;
            $suggestedQty = max(0, round(($avgDailySales * $coverageDays) - $product->quantity));
            $product->avg_daily_sales = $avgDailySales;
            $product->suggested_qty = $suggestedQty;
        }

        return $products;
    }

    /**
     * Get top selling products in a period
     */
    public function getTopSellingProducts($shopId, $fromDate, $toDate, $branchId = null, $categoryId = null, $limit = 10, $orderBy = 'quantity')
    {
        $query = SalesInvoiceItem::select('inventory_id',
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('COUNT(id) as sales_count'),
            DB::raw('SUM(total) as total_revenue')
        )
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->whereHas('inventory', function($q) use ($shopId) {
                $q->where('shop_id', $shopId);
            });

        if ($branchId) {
            $query->whereHas('inventory', function($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            });
        }
        if ($categoryId) {
            $query->whereHas('inventory', function($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }


        $query->groupBy('inventory_id');

        if ($orderBy === 'revenue') {
            $query->orderByDesc('total_revenue');
        } else {
            $query->orderByDesc('total_quantity');
        }

        $items = $query->take($limit)->get();

        // Attach product name
        foreach ($items as $item) {
            $product = Inventory::find($item->inventory_id);
            $item->product_name = $product ? $product->product_name : '';
        }

        return $items;
    }

    /**
     * Get slow moving or dead stock products
     */
public function getSlowMovingProducts($shopId, $fromDate, $toDate, $minSales = 1, $branchId = null, $categoryId = null)
    {
        // Products with sales less than minSales in period
        $soldProductsQuery = SalesInvoiceItem::select('inventory_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('MAX(created_at) as last_sale_date'))
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->whereHas('inventory', function($q) use ($shopId) {
                $q->where('shop_id', $shopId);
            });

        if ($branchId) {
            $soldProductsQuery->whereHas('inventory', function($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            });
        }
        if ($categoryId) {
            $soldProductsQuery->whereHas('inventory', function($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }


        $soldProducts = $soldProductsQuery->groupBy('inventory_id')
            ->having('total_sold', '<', $minSales)
            ->pluck('last_sale_date', 'inventory_id');

        // All products
        $query = Inventory::query()->where('shop_id', $shopId);
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->get();

        $result = collect();
        foreach ($products as $product) {
            $lastSale = isset($soldProducts[$product->id]) ? $soldProducts[$product->id] : null;
            $daysSinceLastSale = $lastSale ? Carbon::parse($lastSale)->diffInDays(Carbon::now()) : null;
            if (!$lastSale || $daysSinceLastSale >= 1) {
                $result->push((object)[
                    'product' => $product,
                    'last_sale_date' => $lastSale,
                    'current_qty' => $product->quantity,
                    'days_since_last_sale' => $daysSinceLastSale,
                ]);
            }
        }
        return $result;
    }

    /**
     * Suggest products to reorder
     */
public function getReorderSuggestions($shopId, $coverageDays = 7, $branchId = null, $categoryId = null)
    {
        // Reuse low stock logic
        return $this->getLowStockProducts($shopId, $coverageDays, $branchId, $categoryId);
    }

    /**
     * Analyze sales trends between two periods
     */
public function getTrendsAnalysis($shopId, $period1From, $period1To, $period2From, $period2To, $branchId = null, $categoryId = null)
    {
        // Get sales for period 1
        $period1 = SalesInvoiceItem::select('inventory_id', DB::raw('SUM(quantity) as total_quantity'))
            ->whereBetween('created_at', [$period1From, $period1To])
            ->whereHas('inventory', function($q) use ($shopId) {
                $q->where('shop_id', $shopId);
            });
        if ($branchId) {
            $period1->whereHas('inventory', function($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            });
        }
        if ($categoryId) {
            $period1->whereHas('inventory', function($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        $period1 = $period1->groupBy('inventory_id')->pluck('total_quantity', 'inventory_id');

        // Get sales for period 2
        $period2 = SalesInvoiceItem::select('inventory_id', DB::raw('SUM(quantity) as total_quantity'))
            ->whereBetween('created_at', [$period2From, $period2To])
            ->whereHas('inventory', function($q) use ($shopId) {
                $q->where('shop_id', $shopId);
            });
        if ($branchId) {
            $period2->whereHas('inventory', function($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            });
        }
        if ($categoryId) {
            $period2->whereHas('inventory', function($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        $period2 = $period2->groupBy('inventory_id')->pluck('total_quantity', 'inventory_id');

        $trends = [];
        foreach ($period1 as $productId => $qty1) {
            $qty2 = isset($period2[$productId]) ? $period2[$productId] : 0;
            $diff = $qty1 - $qty2;
            $trend = $diff > 0 ? 'up' : ($diff < 0 ? 'down' : 'same');
            $trends[] = [
                'product_id' => $productId,
                'product_name' => optional(Inventory::find($productId))->product_name,
                'qty_period1' => $qty1,
                'qty_period2' => $qty2,
                'trend' => $trend,
                'diff' => $diff,
            ];
        }
        return $trends;
    }
}
