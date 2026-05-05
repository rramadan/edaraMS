<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\PDF as DomPDF;

class ProductsByCategoryController extends Controller
{
    protected $dompdf;

    public function __construct(DomPDF $dompdf)
    {
        $this->dompdf = $dompdf;
    }

    /**
     * Display the products by category report page
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;
        
        // Get categories for dropdown
        $categories = Category::where('shop_id', $shop->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        
        // Get branches for dropdown
        $branches = Branch::where('shop_id', $shop->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        
        $products = null;
        $selectedCategory = null;
        
        // If category is selected, fetch products
        if ($request->filled('category_id')) {
            $selectedCategory = Category::find($request->category_id);
            
            if ($selectedCategory) {
                $query = Inventory::where('category_id', $selectedCategory->id)
                    ->with('category');
                
                // Filter by branch if selected
                if ($request->filled('branch_id')) {
                    $query->where('branch_id', $request->branch_id);
                }
                
                // Filter by status if selected
                if ($request->filled('is_active')) {
                    $isActive = $request->is_active === 'true' || $request->is_active === '1';
                    $query->where('is_active', $isActive);
                }
                
                // Search functionality
                if ($request->filled('search')) {
                    $search = $request->search;
                    $query->where(function($q) use ($search) {
                        $q->where('product_name', 'like', "%{$search}%")
                          ->orWhere('barcode', 'like', "%{$search}%")
                          ->orWhere('description', 'like', "%{$search}%");
                    });
                }
                
                // Sorting
                $sortBy = $request->get('sort_by', 'created_at');
                $sortOrder = $request->get('sort_order', 'desc');
                
                $allowedSorts = ['product_name', 'selling_price', 'created_at', 'barcode'];
                if (in_array($sortBy, $allowedSorts)) {
                    $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
                } else {
                    $query->orderBy('created_at', 'desc');
                }
                
                // Pagination
                $products = $query->paginate(20)->appends($request->query());
            }
        }
        
        return view('reports.products-by-category', compact(
            'categories',
            'branches',
            'products',
            'selectedCategory'
        ));
    }
    
    /**
     * Export products to PDF
     */
    public function exportPdf(Request $request)
    {
        if (!$request->filled('category_id')) {
            return redirect()->back()->with('error', 'يرجى اختيار التصنيف');
        }
        
        $category = Category::find($request->category_id);
        
        if (!$category) {
            return redirect()->back()->with('error', 'التصنيف غير موجود');
        }
        
        $query = Inventory::where('category_id', $category->id)->with('category');
        
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }
        
        if ($request->filled('is_active')) {
            $isActive = $request->is_active === 'true' || $request->is_active === '1';
            $query->where('is_active', $isActive);
        }
        
        $products = $query->orderBy('product_name')->get();
        
        $pdf = $this->dompdf->loadView('reports.products-by-category-pdf', [
            'category' => $category,
            'products' => $products,
            'branchId' => $request->branch_id,
            'isActive' => $request->is_active
        ]);
        
        return $pdf->download('products-' . ($category->slug ?? 'category') . '-' . date('Y-m-d') . '.pdf');
    }
    
    /**
     * Export products to Excel
     */
    public function exportExcel(Request $request)
    {
        if (!$request->filled('category_id')) {
            return redirect()->back()->with('error', 'يرجى اختيار التصنيف');
        }
        
        $category = Category::find($request->category_id);
        
        if (!$category) {
            return redirect()->back()->with('error', 'التصنيف غير موجود');
        }
        
        $query = Inventory::where('category_id', $category->id)->with('category');
        
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }
        
        if ($request->filled('is_active')) {
            $isActive = $request->is_active === 'true' || $request->is_active === '1';
            $query->where('is_active', $isActive);
        }
        
        $products = $query->orderBy('product_name')->get();
        
        $filename = 'products-' . ($category->slug ?? 'category') . '-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($products) {
            if (ob_get_length()) ob_end_clean();
            
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // CSV Headers
            fputcsv($file, [
                'كود المنتج',
                'اسم المنتج',
                'سعر البيع',
                'الوحدة',
                'الحالة'
            ]);
            
            // CSV Data
            foreach ($products as $product) {
                fputcsv($file, [
                    $product->barcode ?? 'غير محدد',
                    $product->product_name,
                    number_format($product->selling_price, 2),
                    $product->unit ?? 'قطعة',
                    $product->is_active ? 'نشط' : 'غير نشط'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
