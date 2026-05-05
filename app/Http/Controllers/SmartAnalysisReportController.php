<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SmartAnalysisService;
use App\Services\PdfExportService;
use App\Models\Branch;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Helpers\ArabicHelper;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class SmartAnalysisReportController extends Controller
{
    protected $service;

    public function __construct(SmartAnalysisService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $data = $this->getReportData($request, false); // false = web view (no Arabic processing needed)
        return view('reports.SmartAnalysisReport', $data);
    }

    private function getReportData(Request $request, $forPdf = false)
    {
        $validator = Validator::make($request->all(), [
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
            'branch_id' => 'nullable|exists:branches,id',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'coverage_days' => 'nullable|integer|min:1|max:90',
        ]);

        $user = Auth::user();
        $shopId = $user->shop_id ?? ($user->shop->id ?? null);
        $from = $request->input('from', Carbon::now()->startOfMonth()->toDateString());
        $to = $request->input('to', Carbon::now()->toDateString());
        $branchId = $request->input('branch_id');
        $categoryId = $request->input('category_id');
        $supplierId = $request->input('supplier_id');
        $coverageDays = (int) $request->input('coverage_days', 7);

$lowStockProducts = $this->service->getLowStockProducts($shopId, $coverageDays, $branchId, $categoryId);
$topSellingProducts = $this->service->getTopSellingProducts($shopId, $from, $to, $branchId, $categoryId, 10);
$slowMovingProducts = $this->service->getSlowMovingProducts($shopId, $from, $to, 1, $branchId, $categoryId);
        $reorderSuggestions = $this->service->getReorderSuggestions($shopId, $coverageDays, $branchId, $categoryId, $supplierId);

        // Trends: this period vs previous period
        $period1From = Carbon::parse($from);
        $period1To = Carbon::parse($to);
        $days = $period1From->diffInDays($period1To) + 1;
        $period2To = $period1From->copy()->subDay();
        $period2From = $period2To->copy()->subDays($days - 1);
$trendsAnalysis = $this->service->getTrendsAnalysis($shopId, $period1From, $period1To, $period2From, $period2To, $branchId, $categoryId);

        $branches = Branch::where('shop_id', $shopId)->get();
        $categories = Category::where('shop_id', $shopId)->get();
        $suppliers = Supplier::where('shop_id', $shopId)->get();

        $data = [
            'lowStockProducts' => $lowStockProducts,
            'topSellingProducts' => $topSellingProducts,
            'slowMovingProducts' => $slowMovingProducts,
            'reorderSuggestions' => $reorderSuggestions,
            'trendsAnalysis' => $trendsAnalysis,
            'branches' => $branches,
            'categories' => $categories,
            'suppliers' => $suppliers,
            'from' => $from,
            'to' => $to,
            'branchId' => $branchId,
            'categoryId' => $categoryId,
            'supplierId' => $supplierId,
            'coverageDays' => $coverageDays,
        ];

        // Preprocess Arabic text for PDF exports
        if ($forPdf) {
            $data = $this->processArabicData($data);
        }

        return $data;
    }

    /**
     * Process data with Arabic fixes for PDF rendering
     */
    private function processArabicData($data)
    {
        // Process collections
        $data['lowStockProducts'] = $data['lowStockProducts']->map(function ($product) {
            $product->product_name = ArabicHelper::fixArabic($product->product_name ?? '');
            return $product;
        });

        $data['topSellingProducts'] = $data['topSellingProducts']->map(function ($item) {
            $item->product_name = ArabicHelper::fixArabic($item->product_name ?? '');
            return $item;
        });

        $data['reorderSuggestions'] = $data['reorderSuggestions']->map(function ($product) {
            $product->product_name = ArabicHelper::fixArabic($product->product_name ?? '');
            return $product;
        });

        $data['slowMovingProducts'] = $data['slowMovingProducts']->map(function ($item) {
            if ($item->product) {
                $item->product->product_name = ArabicHelper::fixArabic($item->product->product_name ?? '');
            }
            return $item;
        });

        // Process trends analysis array
        $data['trendsAnalysis'] = collect($data['trendsAnalysis'])->map(function ($trend) {
            $trend['product_name'] = ArabicHelper::fixArabic($trend['product_name'] ?? '');
            return $trend;
        })->toArray();

        // Process branches, categories, suppliers
        $data['branches'] = $data['branches']->map(function ($branch) {
            $branch->name = ArabicHelper::fixArabic($branch->name ?? '');
            return $branch;
        });

        $data['categories'] = $data['categories']->map(function ($category) {
            $category->name = ArabicHelper::fixArabic($category->name ?? '');
            return $category;
        });

        $data['suppliers'] = $data['suppliers']->map(function ($supplier) {
            $supplier->name = ArabicHelper::fixArabic($supplier->name ?? '');
            return $supplier;
        });

        return $data;
    }

    public function export(Request $request)
    {
        $type = $request->input('type', 'pdf');

        $data = $this->getReportData($request);

        if ($type === 'excel') {
            return Excel::download(new \App\Exports\SmartAnalysisExport($data), 'smart-analysis-report-' . date('Y-m-d') . '.xlsx');
        } else {
            // Export to PDF with Arabic support
            return $this->exportToPdf($request);
        }
    }

    /**
     * Export report to PDF with full Arabic support (RTL)
     */
    public function exportToPdf(Request $request)
    {
        try {
            // Get report data with Arabic processing
            $pdfData = $this->getReportData($request, true);

            // Generate PDF using DomPDF with optimized options for Arabic
            $pdf = PDF::setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'enable_font_subsetting' => true,
                'defaultPaperSize' => 'a4',
                'defaultPaperOrientation' => 'landscape',
                'margin_top' => 15,
                'margin_bottom' => 15,
                'margin_left' => 10,
                'margin_right' => 10,
                'dpi' => 96,
                'font_dir' => storage_path('fonts'),
                'font_cache' => storage_path('fonts'),
                'temp_dir' => storage_path('framework/cache/dompdf'),
                'chroot' => public_path(),
                'allowed_remote_hosts' => [],
                'allowed_protocols' => ['file://'],
                'log_output_file' => storage_path('logs/dompdf.log'),
            ])->loadView('reports.smart-analysis-pdf', $pdfData);

            $filename = 'smart-analysis-report-' . date('Y-m-d-His') . '.pdf';
            return $pdf->stream($filename);
        } catch (\Exception $e) {
            \Log::error('PDF Export Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'خطأ في إنشاء ملف PDF: ' . $e->getMessage());
        }
    }
}

