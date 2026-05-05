<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\SalesInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\PDF as DomPDF;
use Carbon\Carbon;

class QuotationReportController extends Controller
{
    protected $dompdf;

    public function __construct(DomPDF $dompdf)
    {
        $this->dompdf = $dompdf;
    }

    /**
     * Display the quotation report by category page
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        // Get filter parameters
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfDay();

        // Base query for quotations
        $quotationsQuery = Quotation::where('shop_id', $shop->id)
            ->whereBetween('created_at', [$startDate, $endDate]);

        // Apply filters
        if ($request->filled('branch_id')) {
            $quotationsQuery->where('branch_id', $request->branch_id);
        }
        if ($request->filled('customer_id')) {
            $quotationsQuery->where('customer_id', $request->customer_id);
        }
        if ($request->filled('employee_id')) {
            $quotationsQuery->where('employee_id', $request->employee_id);
        }
        if ($request->filled('status')) {
            $quotationsQuery->where('status', $request->status);
        }

        // Get quotation IDs for this filter
        $quotationIds = $quotationsQuery->pluck('id');

        // Get status counts
        $statusCounts = Quotation::where('shop_id', $shop->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('status', DB::raw('count(*) as count'), DB::raw('sum(final_amount) as total'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        // Total quotations
        $totalQuotations = $statusCounts->sum('count');
        $totalValue = $statusCounts->sum('total');
        
        // Status counts for display
        $acceptedCount = $statusCounts['accepted']->count ?? 0;
        $convertedCount = $statusCounts['converted']->count ?? 0;
        $rejectedCount = $statusCounts['rejected']->count ?? 0;
        $expiredCount = $statusCounts['expired']->count ?? 0;
        $newCount = $statusCounts['new']->count ?? 0;
        
        // Conversion rate
        $conversionRate = $totalQuotations > 0 ? round((($acceptedCount + $convertedCount) / $totalQuotations) * 100, 1) : 0;
        
        // Acceptance rate
        $acceptanceRate = $totalQuotations > 0 ? round(($acceptedCount / $totalQuotations) * 100, 1) : 0;

        // Get category statistics with status breakdown
        $categoryData = [];
        
        if ($quotationIds->count() > 0) {
            // Get all categories with their quotation counts
            $categories = Category::where('shop_id', $shop->id)->get();
            
            foreach ($categories as $category) {
                $categoryQuotationIds = DB::table('quotation_items')
                    ->where('category_id', $category->id)
                    ->whereIn('quotation_id', $quotationIds)
                    ->pluck('quotation_id')
                    ->unique();
                
                if ($categoryQuotationIds->count() > 0) {
                    $categoryQuotations = Quotation::whereIn('id', $categoryQuotationIds)->get();
                    
                    $accepted = $categoryQuotations->where('status', 'accepted')->count();
                    $converted = $categoryQuotations->where('status', 'converted')->count();
                    $rejected = $categoryQuotations->where('status', 'rejected')->count();
                    $expired = $categoryQuotations->where('status', 'expired')->count();
                    $new = $categoryQuotations->where('status', 'new')->count();
                    
                    $categoryData[] = [
                        'category_id' => $category->id,
                        'category_name' => $category->name,
                        'quotation_count' => $categoryQuotationIds->count(),
                        'total_amount' => $categoryQuotations->sum('final_amount'),
                        'accepted_count' => $accepted,
                        'converted_count' => $converted,
                        'rejected_count' => $rejected,
                        'expired_count' => $expired,
                        'new_count' => $new,
                    ];
                }
            }
            
            // Sort by quotation count descending
            usort($categoryData, function($a, $b) {
                return $b['quotation_count'] - $a['quotation_count'];
            });
        }

        // KPIs
        $mostCategory = !empty($categoryData) ? [
            'category_name' => $categoryData[0]['category_name'],
            'quotation_count' => $categoryData[0]['quotation_count']
        ] : null;

        $mostQuotedProduct = null;
        if ($quotationIds->count() > 0) {
            $mostQuotedProductData = DB::table('quotation_items')
                ->join('inventories', 'quotation_items.inventory_id', '=', 'inventories.id')
                ->whereIn('quotation_items.quotation_id', $quotationIds)
                ->select('inventories.product_name', DB::raw('COUNT(*) as count'))
                ->groupBy('inventories.product_name')
                ->orderByDesc('count')
                ->first();
            
            if ($mostQuotedProductData) {
                $mostQuotedProduct = [
                    'product_name' => $mostQuotedProductData->product_name,
                    'count' => $mostQuotedProductData->count
                ];
            }
        }

        // Get dropdown data
        $branches = Branch::where('shop_id', $shop->id)->where('is_active', true)->orderBy('name')->get();
        $customers = Customer::where('shop_id', $shop->id)->orderBy('name')->get();
        $employees = Employee::where('shop_id', $shop->id)->with('user')->get();

        return view('reports.quotations-by-category', compact(
            'categoryData',
            'statusCounts',
            'totalQuotations',
            'totalValue',
            'conversionRate',
            'acceptanceRate',
            'acceptedCount',
            'convertedCount',
            'rejectedCount',
            'expiredCount',
            'mostCategory',
            'mostQuotedProduct',
            'branches',
            'customers',
            'employees',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Show detailed quotations for a specific category
     */
    public function showCategory(Request $request, $categoryId)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $category = Category::findOrFail($categoryId);
        $categoryName = $category->name;

        // Get filter parameters
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfDay();

        // Build base query for quotations with filters
        $quotationsQuery = Quotation::where('shop_id', $shop->id)
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($request->filled('branch_id')) {
            $quotationsQuery->where('branch_id', $request->branch_id);
        }
        if ($request->filled('customer_id')) {
            $quotationsQuery->where('customer_id', $request->customer_id);
        }
        if ($request->filled('employee_id')) {
            $quotationsQuery->where('employee_id', $request->employee_id);
        }
        if ($request->filled('status')) {
            $quotationsQuery->where('status', $request->status);
        }

        $quotationIds = $quotationsQuery->pluck('id');

        // Get quotation items for this category
        $itemsQuery = QuotationItem::where('category_id', $categoryId)
            ->whereIn('quotation_id', $quotationIds)
            ->with(['quotation.branch', 'quotation.customer', 'quotation.employee', 'inventory']);

        // Get paginated items
        $items = $itemsQuery->orderByDesc('quotation_id')->paginate(20)->appends($request->query());

        // Transform items for view
        $detailedItems = [];
        foreach ($items as $item) {
            $detailedItems[] = [
                'quotation_number' => $item->quotation->quotation_number,
                'customer_name' => $item->quotation->customer->name ?? 'غير محدد',
                'branch_name' => $item->quotation->branch->name ?? 'غير محدد',
                'product_name' => $item->product_name,
                'price_per_unit' => $item->price_per_unit,
                'created_at' => $item->created_at,
                'status' => $item->quotation->status,
            ];
        }

        // Category summary
        $categoryQuotations = Quotation::whereIn('id', $quotationIds)
            ->whereHas('items', function($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            })
            ->get();

        $categorySummary = [
            'total_quotations' => $categoryQuotations->count(),
            'total_value' => $categoryQuotations->sum('final_amount'),
            'accepted_count' => $categoryQuotations->where('status', 'accepted')->count(),
            'converted_count' => $categoryQuotations->where('status', 'converted')->count(),
            'rejected_count' => $categoryQuotations->where('status', 'rejected')->count(),
            'expired_count' => $categoryQuotations->where('status', 'expired')->count(),
        ];

        // Get dropdown data
        $branches = Branch::where('shop_id', $shop->id)->where('is_active', true)->orderBy('name')->get();
        $customers = Customer::where('shop_id', $shop->id)->orderBy('name')->get();
        $employees = Employee::where('shop_id', $shop->id)->with('user')->get();

        return view('reports.quotations-category-detail', compact(
            'categoryId',
            'categoryName',
            'items',
            'detailedItems',
            'categorySummary',
            'branches',
            'customers',
            'employees',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Export report to PDF
     */
    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfDay();

        // Get quotation IDs based on filters
        $quotationsQuery = Quotation::where('shop_id', $shop->id)
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($request->filled('branch_id')) {
            $quotationsQuery->where('branch_id', $request->branch_id);
        }
        if ($request->filled('customer_id')) {
            $quotationsQuery->where('customer_id', $request->customer_id);
        }
        if ($request->filled('employee_id')) {
            $quotationsQuery->where('employee_id', $request->employee_id);
        }
        if ($request->filled('status')) {
            $quotationsQuery->where('status', $request->status);
        }

        $quotationIds = $quotationsQuery->pluck('id');

        // Get category statistics
        $categoryData = [];
        
        if ($quotationIds->count() > 0) {
            $categories = Category::where('shop_id', $shop->id)->get();
            
            foreach ($categories as $category) {
                $categoryQuotationIds = DB::table('quotation_items')
                    ->where('category_id', $category->id)
                    ->whereIn('quotation_id', $quotationIds)
                    ->pluck('quotation_id')
                    ->unique();
                
                if ($categoryQuotationIds->count() > 0) {
                    $categoryQuotations = Quotation::whereIn('id', $categoryQuotationIds)->get();
                    
                    $categoryData[] = [
                        'category_name' => $category->name,
                        'quotation_count' => $categoryQuotationIds->count(),
                        'total_amount' => $categoryQuotations->sum('final_amount'),
                        'accepted_count' => $categoryQuotations->where('status', 'accepted')->count(),
                        'converted_count' => $categoryQuotations->where('status', 'converted')->count(),
                    ];
                }
            }
            
            usort($categoryData, function($a, $b) {
                return $b['quotation_count'] - $a['quotation_count'];
            });
        }

        // Status counts
        $statusCounts = Quotation::where('shop_id', $shop->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('status', DB::raw('count(*) as count'), DB::raw('sum(final_amount) as total'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $totalQuotations = $statusCounts->sum('count');
        $totalValue = $statusCounts->sum('total');

        $pdf = $this->dompdf->loadView('reports.quotations-by-category-pdf', [
            'categoryData' => $categoryData,
            'statusCounts' => $statusCounts,
            'totalQuotations' => $totalQuotations,
            'totalValue' => $totalValue,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);

        return $pdf->download('quotations-report-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export report to Excel/CSV
     */
    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfDay();

        // Get quotation IDs based on filters
        $quotationsQuery = Quotation::where('shop_id', $shop->id)
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($request->filled('branch_id')) {
            $quotationsQuery->where('branch_id', $request->branch_id);
        }
        if ($request->filled('customer_id')) {
            $quotationsQuery->where('customer_id', $request->customer_id);
        }
        if ($request->filled('employee_id')) {
            $quotationsQuery->where('employee_id', $request->employee_id);
        }
        if ($request->filled('status')) {
            $quotationsQuery->where('status', $request->status);
        }

        $quotationIds = $quotationsQuery->pluck('id');

        // Get category statistics
        $categoryData = [];
        
        if ($quotationIds->count() > 0) {
            $categories = Category::where('shop_id', $shop->id)->get();
            
            foreach ($categories as $category) {
                $categoryQuotationIds = DB::table('quotation_items')
                    ->where('category_id', $category->id)
                    ->whereIn('quotation_id', $quotationIds)
                    ->pluck('quotation_id')
                    ->unique();
                
                if ($categoryQuotationIds->count() > 0) {
                    $categoryQuotations = Quotation::whereIn('id', $categoryQuotationIds)->get();
                    
                    $categoryData[] = [
                        'category_name' => $category->name,
                        'quotation_count' => $categoryQuotationIds->count(),
                        'total_amount' => $categoryQuotations->sum('final_amount'),
                        'accepted_count' => $categoryQuotations->where('status', 'accepted')->count(),
                        'converted_count' => $categoryQuotations->where('status', 'converted')->count(),
                    ];
                }
            }
            
            usort($categoryData, function($a, $b) {
                return $b['quotation_count'] - $a['quotation_count'];
            });
        }

        $filename = 'quotations-report-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($categoryData) {
            if (ob_get_length()) ob_end_clean();

            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // CSV Headers
            fputcsv($file, [
                'اسم التصنيف',
                'عدد عروض الأسعار',
                'إجمالي القيمة',
                'المقبولة',
                'المحوّلة'
            ]);

            // CSV Data
            foreach ($categoryData as $category) {
                fputcsv($file, [
                    $category['category_name'],
                    $category['quotation_count'],
                    number_format($category['total_amount'], 2),
                    $category['accepted_count'],
                    $category['converted_count']
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
