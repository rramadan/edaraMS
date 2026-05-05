<?php

namespace App\Http\Controllers;

use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\Invoice;
use App\Models\Inventory;
use App\Models\Category;
use App\Models\ProductBatch;
use App\Models\Notification;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\SalesReturn;
use App\Models\CashCollection;
use App\Models\SupplierCashCollection;
use App\Models\Supplier;
use App\Models\Payslip;
use App\Models\Advance;
use App\Models\Attendance;
use App\Models\EmployeeTransaction;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Arr;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function unpaidInvoices()
    {
        $user = Auth::user();
        $shop = $user->shop;
        $unpaidInvoices = SalesInvoice::where('shop_id', $shop->id)
            ->where('remaining_balance', '>', 0)
            ->with('customer')
            ->latest()
            ->get();
        return view('reports.unpaid-invoices', compact('unpaidInvoices'));
    }

    public function customerDebts()
    {
        $user = Auth::user();
        $shop = $user->shop;
        $customers = Customer::where('shop_id', $shop->id)
            ->get()
            ->sortByDesc('debt');
        return view('reports.customer-debts', compact('customers'));
    }

    public function payments()
    {
        $user = Auth::user();
        $shop = $user->shop;
        $payments = CashCollection::where('shop_id', $shop->id)
            ->with('customer')
            ->latest()
            ->get();
        return view('reports.payments', compact('payments'));
    }

    public function salesReports(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $query = SalesInvoice::where('shop_id', $shop->id)
            ->with(['branch', 'employee', 'customer', 'items.inventory']);

        // Apply filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $salesInvoices = $query->get();

        // Calculate totals
        $totalSales = $salesInvoices->sum('total');
        $totalDiscount = $salesInvoices->sum('discount');
        $totalTax = $salesInvoices->sum('tax');
        $netSales = $totalSales - $totalDiscount + $totalTax;

        $branches = Branch::where('shop_id', $shop->id)->get();
        $employees = Employee::where('shop_id', $shop->id)->with('user')->get();

        return view('reports.sales', compact(
            'salesInvoices',
            'totalSales',
            'totalDiscount',
            'totalTax',
            'netSales',
            'branches',
            'employees'
        ));
    }

    /**
     * تقرير الفواتير المبيعات
     */
    public function invoicesReport(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $query = SalesInvoice::where('shop_id', $shop->id)
            ->with(['branch', 'employee', 'customer', 'items.inventory']);

        // Apply filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $invoices = $query->latest()->paginate(50);

        // Calculate totals
        $totalSales = $invoices->sum('total');
        $totalDiscount = $invoices->sum('discount');
        $totalTax = $invoices->sum('tax');
        $netSales = $totalSales - $totalDiscount + $totalTax;
        $invoiceCount = $invoices->count();

        // Invoice status counts
        $paidCount = $invoices->where('status', 'paid')->count();
        $unpaidCount = $invoices->where('status', 'unpaid')->count();
        $overdueCount = $invoices->where('status', 'overdue')->count();

        $branches = Branch::where('shop_id', $shop->id)->get();
        $employees = Employee::where('shop_id', $shop->id)->with('user')->get();
        $customers = Customer::where('shop_id', $shop->id)->take(200)->get();

        return view('reports.invoices', compact(
            'invoices',
            'totalSales',
            'totalDiscount',
            'totalTax',
            'netSales',
            'invoiceCount',
            'paidCount',
            'unpaidCount', 
            'overdueCount',
            'branches',
            'employees',
            'customers'
        ));
    }

    /**
     * تصدير تقرير الفواتير PDF
     */
    public function exportInvoicesPdf(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $query = SalesInvoice::where('shop_id', $shop->id)
            ->with(['branch', 'employee', 'customer', 'items.inventory']);

        // Apply same filters as main report
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->get();

        if ($invoices->isEmpty()) {
            return redirect()->back()->with('error', 'لا يوجد بيانات للتصدير');
        }

        // Calculate totals for PDF
        $totalSales = $invoices->sum('total');
        $totalDiscount = $invoices->sum('discount');
        $totalTax = $invoices->sum('tax');
        $netSales = $totalSales - $totalDiscount + $totalTax;

        $pdf = \PDF::loadView('reports.invoices-pdf', compact('invoices', 'totalSales', 'totalDiscount', 'totalTax', 'netSales'));
        return $pdf->download('invoices-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * تصدير تقرير الفواتير Excel
     */
    public function exportInvoicesExcel(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $query = SalesInvoice::where('shop_id', $shop->id)
            ->with(['branch', 'employee', 'customer', 'items.inventory']);

        // Apply filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->get();

        if ($invoices->isEmpty()) {
            return redirect()->back()->with('error', 'لا يوجد بيانات للتصدير');
        }

        $filename = 'invoices-report-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($invoices) {
            if (ob_get_length()) ob_end_clean();
            $file = fopen('php://output', 'w');
            fwrite($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            fputcsv($file, ['رقم الفاتورة', 'التاريخ', 'العميل', 'الفرع', 'الموظف', 'الإجمالي', 'الخصم', 'الضريبة', 'صافي', 'الحالة']);

            foreach ($invoices as $invoice) {
                fputcsv($file, [
                    $invoice->id,
                    $invoice->created_at->format('Y-m-d H:i'),
                    $invoice->customer->name ?? 'غير محدد',
                    $invoice->branch->name ?? 'غير محدد',
                    $invoice->employee->user->name ?? 'غير محدد',
                    number_format($invoice->total, 2),
                    number_format($invoice->discount, 2),
                    number_format($invoice->tax, 2),
                    number_format($invoice->total - $invoice->discount + $invoice->tax, 2),
                    $invoice->status ?? 'غير محدد'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function profitsAndLosses(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        // Sales revenue
        $salesRevenue = SalesInvoice::where('shop_id', $shop->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total');

        // Cost of goods sold (COGS) - from purchase invoices
        $cogs = Invoice::whereHas('supplier', function($q) use ($shop) {
            $q->where('shop_id', $shop->id);
        })
        ->whereBetween('created_at', [$startDate, $endDate])
        ->sum('total');

        // Gross profit
        $grossProfit = $salesRevenue - $cogs;

        // Operating expenses (if any - this would need additional models)
        $operatingExpenses = 0; // Placeholder

        // Net profit
        $netProfit = $grossProfit - $operatingExpenses;

        return view('reports.profits-losses', compact(
            'salesRevenue',
            'cogs',
            'grossProfit',
            'operatingExpenses',
            'netProfit',
            'startDate',
            'endDate'
        ));
    }

    public function employeesReport(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop ?? Shop::firstOrFail();
        $shopId = $shop->id;

        $month = $request->get('month');
        $type = $request->get('type');

        $monthFilter = null;
        if ($month) {
            $monthFilter = Carbon::createFromFormat('Y-m', $month);
        }

        // Query employees with latest payslip for the month
        $employeesQuery = Employee::where('shop_id', $shopId)
            ->with(['user', 'branch', 'latestPayslip' => function($q) use ($monthFilter) {
                if ($monthFilter) {
                    $q->where('year', $monthFilter->year)
                      ->where('month', $monthFilter->month)
                      ->latest('paid_date');
                } else {
                    $q->latest('paid_date');
                }
            }])
            ->withCount(['attendances' => function($q) use ($monthFilter) {
                if ($monthFilter) {
                    $q->whereYear('attendance_date', $monthFilter->year)
                      ->whereMonth('attendance_date', $monthFilter->month);
                }
            }, 'advances' => function($q) use ($monthFilter) {
                if ($monthFilter) {
                    $q->whereYear('created_at', $monthFilter->year)
                      ->whereMonth('created_at', $monthFilter->month);
                }
            }]);

        if ($type === 'salary') {
            $employeesQuery->has('latestPayslip');
        }

        $employees = $employeesQuery->orderBy('id', 'desc')->paginate(20);

        // Compute totals
        $salariesQuery = Payslip::whereHas('employee', function($q) use ($shopId) {
            $q->where('shop_id', $shopId);
        });

        if ($monthFilter) {
            $salariesQuery->where('year', $monthFilter->year)
                          ->where('month', $monthFilter->month);
        }
        $totalSalaries = $salariesQuery->sum('net_salary');

        $attendanceQuery = Attendance::whereHas('employee', function($q) use ($shopId) {
            $q->where('shop_id', $shopId);
        });
        if ($monthFilter) {
            $attendanceQuery->whereYear('attendance_date', $monthFilter->year)
                            ->whereMonth('attendance_date', $monthFilter->month);
        }
        $totalAttendance = $attendanceQuery->count();

        $advancesQuery = Advance::whereHas('employee', function($q) use ($shopId) {
            $q->where('shop_id', $shopId);
        });
        if ($monthFilter) {
            $advancesQuery->whereYear('created_at', $monthFilter->year)
                          ->whereMonth('created_at', $monthFilter->month);
        }
        $totalAdvances = $advancesQuery->sum('amount') ?? 0;

        return view('reports.employees', compact('employees', 'totalSalaries', 'totalAttendance', 'totalAdvances', 'month', 'type', 'shop'));
    }

    public function exportEmployeesPdf(Request $request)
    {
        $user = Auth::user();
        $shopId = $user->shop_id ?? 1;

        $month = $request->get('month');
        $type = $request->get('type');

        $query = \App\Models\Payslip::with(['employee.user', 'employee.branch'])
            ->whereHas('employee', function($q) use ($shopId) {
                $q->where('shop_id', $shopId);
            });

        if ($month) {
            $startOfMonth = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
            $endOfMonth = $startOfMonth->copy()->endOfMonth();
            $query->where('year', $startOfMonth->year)->where('month', $startOfMonth->month);
        }

        $payslips = $query->get();
        $totalSalaries = $payslips->sum('net_salary');

        $pdf = \PDF::loadView('reports.employees-pdf', compact('payslips', 'totalSalaries', 'month'));
        return $pdf->download('employees-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportEmployeesExcel(Request $request)
    {
        $user = Auth::user();
        $shopId = $user->shop_id ?? 1;

        $month = $request->get('month');

        $query = \App\Models\Payslip::with(['employee.user'])
            ->whereHas('employee', function($q) use ($shopId) {
                $q->where('shop_id', $shopId);
            });

        if ($month) {
            $startOfMonth = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
            $endOfMonth = $startOfMonth->copy()->endOfMonth();
            $query->where('year', $startOfMonth->year)->where('month', $startOfMonth->month);
        }

        $payslips = $query->get();

        $filename = 'employees-report-' . now()->format('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($payslips) {
            if (ob_get_length()) ob_end_clean();
            $file = fopen('php://output', 'w');
            fwrite($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            fputcsv($file, ['الموظف', 'الراتب الأساسي', 'المكافآت', 'الخصومات', 'الصافي']);

            foreach ($payslips as $payslip) {
                fputcsv($file, [
                    $payslip->employee->user->name ?? 'غير محدد',
                    number_format($payslip->basic_salary ?? 0, 2),
                    number_format($payslip->bonuses ?? 0, 2),
                    number_format($payslip->deductions ?? 0, 2),
                    number_format($payslip->net_salary ?? 0, 2)
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function bestSellingProducts(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $bestSelling = SalesInvoiceItem::select(
                'inventory_id',
                DB::raw('SUM(sales_invoice_items.quantity) as total_quantity'),
                DB::raw('SUM(sales_invoice_items.total) as total_revenue')
            )
            ->join('sales_invoices', 'sales_invoice_items.sales_invoice_id', '=', 'sales_invoices.id')
            ->join('inventories', 'sales_invoice_items.inventory_id', '=', 'inventories.id')
            ->where('sales_invoices.shop_id', $shop->id)
            ->whereBetween('sales_invoices.created_at', [$startDate, $endDate])
            ->groupBy('inventory_id')
            ->orderBy('total_quantity', 'desc')
            ->with('inventory')
            ->take(20)
            ->get();

        return view('reports.best-selling', compact('bestSelling', 'startDate', 'endDate'));
    }

    /**
     * تقرير المخزون العام
     */
    public function inventoryReports(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $query = Inventory::where('shop_id', $shop->id)
            ->with(['branch', 'category']);

        // Apply filters - updated for blade compatibility
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }
        if ($request->filled('category') || $request->filled('category_id')) {
            $categoryId = $request->category ?? $request->category_id;
            $query->where('category_id', $categoryId);
        }
        if (($request->filled('low_stock') && $request->low_stock == '1') || $request->get('stock_status') == 'low') {
            $query->whereRaw('quantity <= 10');
        }
        if ($request->get('stock_status') == 'out') {
            $query->where('quantity', '<=', 0);
        }

        $inventories = $query->latest()->paginate(50);

        // Summary stats - filtered
        $totalItems = $query->count();
        $lowStockCount = $query->clone()->whereRaw('quantity <= 10')->count();
        $totalValue = $query->clone()->sum(DB::raw('quantity * purchase_price'));
        $sellingValue = $query->clone()->sum(DB::raw('quantity * COALESCE(selling_price, 0)'));

        $branches = Branch::where('shop_id', $shop->id)->get();
        $categories = Category::where('shop_id', $shop->id)->get();

        return view('reports.inventory', compact(
            'inventories', 'totalItems', 'lowStockCount', 'totalValue', 'sellingValue', 'branches', 'categories'
        ));
    }

    public function reportsByBranch(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $branchReports = Branch::where('shop_id', $shop->id)
            ->with(['salesInvoices' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->get()
            ->map(function($branch) {
                $sales = $branch->salesInvoices;
                return [
                    'branch' => $branch,
                    'total_sales' => $sales->sum('total'),
                    'total_invoices' => $sales->count(),
                    'average_sale' => $sales->count() > 0 ? $sales->avg('total') : 0,
                ];
            });

        return view('reports.by-branch', compact('branchReports', 'startDate', 'endDate'));
    }

    public function reportsByEmployee(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $employeeReports = Employee::where('shop_id', $shop->id)
            ->with(['user', 'salesInvoices' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->get()
            ->map(function($employee) {
                $sales = $employee->salesInvoices;
                return [
                    'employee' => $employee->user,
                    'total_sales' => $sales->sum('total'),
                    'total_invoices' => $sales->count(),
                    'average_sale' => $sales->count() > 0 ? $sales->avg('total') : 0,
                ];
            });

        return view('reports.by-employee', compact('employeeReports', 'startDate', 'endDate'));
    }

    protected function getExpiryReportRows(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $days = intval($request->get('days', $shop->getSetting('expiry_alert_days', 30)));
        $branchId = $request->get('branch_id');
        $categoryId = $request->get('category_id');
        $inventoryId = $request->get('inventory_id');

        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays($days);

        $batches = ProductBatch::with(['inventory.branch', 'inventory.category'])
            ->where('quantity', '>', 0)
            ->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [$startDate, $endDate])
            ->whereHas('inventory');

        if ($branchId) {
            $batches->whereHas('inventory', fn($q) => $q->where('branch_id', $branchId));
        }

        if ($categoryId) {
            $batches->whereHas('inventory', fn($q) => $q->where('category_id', $categoryId));
        }

        if ($inventoryId) {
            $batches->where('inventory_id', $inventoryId);
        }

        $rawBatches = $batches->orderBy('expiry_date', 'asc')->get();

        $reportRows = $rawBatches
            ->groupBy('inventory_id')
            ->map(function ($items) use ($days) {
                $inventory = $items->first()->inventory;
                $totalQuantity = $items->sum('quantity');
                $nearestExpiry = $items->min('expiry_date');
                $daysRemaining = Carbon::today()->diffInDays(Carbon::parse($nearestExpiry), false);

                $status = 'good';
                if ($daysRemaining < 0) {
                    $status = 'expired';
                } elseif ($daysRemaining <= $days) {
                    $status = 'near_expiry';
                }

                return [
                    'inventory' => $inventory,
                    'total_quantity' => $totalQuantity,
                    'nearest_expiry' => $nearestExpiry,
                    'days_remaining' => $daysRemaining,
                    'status' => $status,
                    'items' => $items,
                ];
            })
            ->sortBy('nearest_expiry');

        $branches = Branch::where('shop_id', $shop->id)->get();
        $categories = Inventory::where('shop_id', $shop->id)->distinct('category_id')->pluck('category_id');
        $inventories = Inventory::where('shop_id', $shop->id)->get();

        return compact('reportRows', 'days', 'branches', 'categories', 'inventories', 'branchId', 'categoryId', 'inventoryId');
    }

    public function expiryReport(Request $request)
    {
        $data = $this->getExpiryReportRows($request);
        return view('reports.expiry', $data);
    }

    public function exportExpiryExcel(Request $request)
    {
        $request->merge(['days' => $request->get('days', 30)]);
        $data = $this->getExpiryReportRows($request);

        if (empty($data['reportRows']) || $data['reportRows']->isEmpty()) {
            return redirect()->back()->with('error', 'لا يوجد بيانات للتصدير');
        }

        $reportRows = $data['reportRows'];
        $filename = 'expiry-report-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($reportRows) {
            if (ob_get_length()) ob_end_clean();
            $file = fopen('php://output', 'w');

            // Add UTF-8 BOM to support Arabic and English text in Excel
            fwrite($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['المنتج', 'الكمية', 'تاريخ الصلاحية', 'الأيام المتبقية', 'الحالة']);

            foreach ($reportRows as $row) {
                $cells = [
                    $row['inventory']->product_name,
                    $row['total_quantity'],
                    $row['nearest_expiry']->format('Y-m-d'),
                    $row['days_remaining'],
                    $row['status'],
                ];

                // Ensure strings are UTF-8
                $cells = array_map(function ($value) {
                    if (is_string($value)) {
                        return mb_convert_encoding($value, 'UTF-8', 'UTF-8');
                    }
                    return $value;
                }, $cells);

                fputcsv($file, $cells);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportExpiryPdf(Request $request)
    {
        $request->merge(['days' => $request->get('days', 30)]);
        $data = $this->getExpiryReportRows($request);

        if (empty($data['reportRows']) || $data['reportRows']->isEmpty()) {
            return redirect()->back()->with('error', 'لا يوجد بيانات للتصدير');
        }

        $reportRows = $data['reportRows'];

        $dompdf = app('dompdf.wrapper');
        $pdf = $dompdf->loadView('reports.expiry-pdf', compact('reportRows'));
        return $pdf->download('expiry-report-' . date('Y-m-d') . '.pdf');
    }

    public function sendExpiryNotifications(Request $request)
    {
        $shop = Auth::user()->shop;

        if (!$request->filled('days')) {
            $request->merge(['days' => $shop->getSetting('expiry_alert_days', 30)]);
        }

        $data = $this->getExpiryReportRows($request);
        $reportRows = $data['reportRows'];

        if ($reportRows->isEmpty()) {
            return back()->with('success', 'لا توجد دفعات قريبة من انتهاء الصلاحية حاليًا.');
        }

        foreach ($reportRows as $row) {
            $inventory = $row['inventory'];
            foreach ($row['items'] as $batch) {
                $message = "المنتج {$inventory->product_name} (دفعة: {$batch->batch_number}) سينتهي خلال {$batch->days_remaining} يومًا";

                foreach ($shop->users as $user) {
                    Notification::firstOrCreate([
                        'employee_id' => $user->id,
                        'notification_type' => 'other',
                        'title' => 'تنبيه انتهاء صلاحية المنتج',
                        'message' => $message,
                        'related_to_id' => $batch->id,
                    ], [
                        'created_by' => Auth::id(),
                    ]);
                }
            }
        }

        return back()->with('success', 'تم إرسال التنبيهات إلى النظام.');
    }

    public function sendExpiryNotificationsAjax(Request $request)
    {
        $shop = Auth::user()->shop;

        if (!$request->filled('days')) {
            $request->merge(['days' => $shop->getSetting('expiry_alert_days', 30)]);
        }

        $data = $this->getExpiryReportRows($request);
        $reportRows = $data['reportRows'];

        if ($reportRows->isEmpty()) {
            return response()->json([
                'status' => 'empty',
                'message' => 'لا توجد دفعات قريبة من انتهاء الصلاحية حاليًا.',
            ]);
        }

        $createdCount = 0;

        foreach ($reportRows as $row) {
            $inventory = $row['inventory'];
            foreach ($row['items'] as $batch) {
                $message = "المنتج {$inventory->product_name} (دفعة: {$batch->batch_number}) سينتهي خلال {$batch->days_remaining} يومًا";

                foreach ($shop->users as $user) {
                    $notification = Notification::firstOrCreate([
                        'employee_id' => $user->id,
                        'notification_type' => 'other',
                        'title' => 'تنبيه انتهاء صلاحية المنتج',
                        'message' => $message,
                        'related_to_id' => $batch->id,
                    ], [
                        'created_by' => Auth::id(),
                    ]);

                    if ($notification->wasRecentlyCreated) {
                        $createdCount++;
                    }
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'تم إرسال التنبيهات إلى النظام.',
            'created' => $createdCount,
        ]);
    }

    public function customerPurchasesAndCollections(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $query = Customer::where('shop_id', $shop->id)
            ->with(['invoices' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate])->with('items.inventory');
            }, 'cashCollections' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('collection_date', [$startDate, $endDate]);
            }]);

        // Apply filters
        if ($request->filled('branch_id')) {
            $query->whereHas('invoices', function($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            });
        }
        if ($request->filled('payment_method')) {
            $query->whereHas('invoices', function($q) use ($request) {
                $q->where('payment_method', $request->payment_method);
            });
        }
        if ($request->filled('customer_id')) {
            $query->where('id', $request->customer_id);
        }
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $customers = $query->get()->map(function($customer) use ($startDate, $endDate) {
            $salesInvoices = $customer->invoices;
            $cashCollections = $customer->cashCollections;

            $totalInvoices = $salesInvoices->count();
            $totalPurchases = $salesInvoices->sum('total');
            $totalDiscounts = $salesInvoices->sum('discount');
            $totalTaxes = $salesInvoices->sum('tax');
            $netSales = $totalPurchases - $totalDiscounts + $totalTaxes;

            $totalCollected = $cashCollections->sum('amount');
            $cashCollected = $cashCollections->where('collection_date', '>=', $startDate)
                ->where('collection_date', '<=', $endDate)
                ->sum('amount'); // Assuming cash is the default, adjust if needed
            $electronicCollected = 0; // Placeholder, adjust based on your payment method logic
            $adjustments = 0; // Placeholder for adjustments

            $balance = $netSales - $totalCollected;
            $balanceStatus = $balance > 0 ? 'debtor' : ($balance < 0 ? 'creditor' : 'balanced');

            $averageInvoiceValue = $totalInvoices > 0 ? $netSales / $totalInvoices : 0;
            $lastPurchaseDate = $salesInvoices->isNotEmpty() ? Carbon::parse($salesInvoices->max('created_at')) : null;
            $lastCollectionDate = $cashCollections->isNotEmpty() ? Carbon::parse($cashCollections->max('collection_date')) : null;

            return [
                'customer' => $customer,
                'total_invoices' => $totalInvoices,
                'total_purchases' => $totalPurchases,
                'total_discounts' => $totalDiscounts,
                'total_taxes' => $totalTaxes,
                'net_sales' => $netSales,
                'total_collected' => $totalCollected,
                'cash_collected' => $cashCollected,
                'electronic_collected' => $electronicCollected,
                'adjustments' => $adjustments,
                'balance' => $balance,
                'balance_status' => $balanceStatus,
                'average_invoice_value' => $averageInvoiceValue,
                'last_purchase_date' => $lastPurchaseDate,
                'last_collection_date' => $lastCollectionDate,
            ];
        });

        // Sorting
        $sortBy = $request->get('sort_by', 'name');
        $sortDirection = $request->get('sort_direction', 'asc');

        $customers = $customers->sortBy(function($item) use ($sortBy) {
            switch ($sortBy) {
                case 'highest_debt':
                    return $item['balance'];
                case 'highest_purchases':
                    return -$item['net_sales'];
                case 'highest_collections':
                    return -$item['total_collected'];
                case 'name':
                default:
                    return $item['customer']->name;
            }
        }, SORT_REGULAR, $sortDirection === 'desc');

        // Summary calculations
        $totalCustomers = $customers->count();
        $totalAllPurchases = $customers->sum('net_sales');
        $totalAllCollections = $customers->sum('total_collected');
        $totalOutstandingBalance = $customers->sum('balance');

        $branches = Branch::where('shop_id', $shop->id)->get();
        $allCustomers = Customer::where('shop_id', $shop->id)->get();

        return view('reports.customer-purchases-collections', compact(
            'customers',
            'totalCustomers',
            'totalAllPurchases',
            'totalAllCollections',
            'totalOutstandingBalance',
            'branches',
            'allCustomers',
            'startDate',
            'endDate',
            'sortBy',
            'sortDirection'
        ));
    }

    public function exportCustomerPurchasesCollectionsPdf(Request $request)
    {
        if (!extension_loaded('intl')) {
            return response('خطأ: مكتبة PHP Intl غير مفعلة على السيرفر. يرجى تفعيل extension=intl في ملف php.ini وإعادة تشغيل Apache.', 500)
                ->header('Content-Type', 'text/plain; charset=UTF-8');
        }

        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $query = Customer::where('shop_id', $shop->id)
            ->with(['invoices' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }, 'cashCollections' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('collection_date', [$startDate, $endDate]);
            }]);

        // Apply filters
        if ($request->filled('branch_id')) {
            $query->whereHas('invoices', function($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            });
        }
        if ($request->filled('payment_method')) {
            $query->whereHas('invoices', function($q) use ($request) {
                $q->where('payment_method', $request->payment_method);
            });
        }
        if ($request->filled('customer_id')) {
            $query->where('id', $request->customer_id);
        }
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $customers = $query->get()->map(function($customer) use ($startDate, $endDate) {
            $salesInvoices = $customer->invoices;
            $cashCollections = $customer->cashCollections;

            $totalInvoices = $salesInvoices->count();
            $totalPurchases = $salesInvoices->sum('total');
            $totalDiscounts = $salesInvoices->sum('discount');
            $totalTaxes = $salesInvoices->sum('tax');
            $netSales = $totalPurchases - $totalDiscounts + $totalTaxes;

            $totalCollected = $cashCollections->sum('amount');
            $cashCollected = $cashCollections->where('collection_date', '>=', $startDate)
                ->where('collection_date', '<=', $endDate)
                ->sum('amount');
            $electronicCollected = 0;
            $adjustments = 0;

            $balance = $netSales - $totalCollected;
            $balanceStatus = $balance > 0 ? 'debtor' : ($balance < 0 ? 'creditor' : 'balanced');

            $averageInvoiceValue = $totalInvoices > 0 ? $netSales / $totalInvoices : 0;
            $lastPurchaseDate = $salesInvoices->max('created_at') ? Carbon::parse($salesInvoices->max('created_at')) : null;
            $lastCollectionDate = $cashCollections->max('collection_date') ? Carbon::parse($cashCollections->max('collection_date')) : null;

            return [
                'customer' => $customer,
                'total_invoices' => $totalInvoices,
                'total_purchases' => $totalPurchases,
                'total_discounts' => $totalDiscounts,
                'total_taxes' => $totalTaxes,
                'net_sales' => $netSales,
                'total_collected' => $totalCollected,
                'cash_collected' => $cashCollected,
                'electronic_collected' => $electronicCollected,
                'adjustments' => $adjustments,
                'balance' => $balance,
                'balance_status' => $balanceStatus,
                'average_invoice_value' => $averageInvoiceValue,
                'last_purchase_date' => $lastPurchaseDate,
                'last_collection_date' => $lastCollectionDate,
            ];
        });

        // Sorting
        $sortBy = $request->get('sort_by', 'name');
        $sortDirection = $request->get('sort_direction', 'asc');

        $customers = $customers->sortBy(function($item) use ($sortBy) {
            switch ($sortBy) {
                case 'highest_debt':
                    return $item['balance'];
                case 'highest_purchases':
                    return -$item['net_sales'];
                case 'highest_collections':
                    return -$item['total_collected'];
                case 'name':
                default:
                    return $item['customer']->name;
            }
        }, SORT_REGULAR, $sortDirection === 'desc');

        // Summary calculations
        $totalCustomers = $customers->count();
        $totalAllPurchases = $customers->sum('net_sales');
        $totalAllCollections = $customers->sum('total_collected');
        $totalOutstandingBalance = $customers->sum('balance');

        // تنظيف الذاكرة المؤقتة لضمان عدم وجود مسافات تفسد ملف PDF
        if (ob_get_length()) ob_end_clean();

        // إعدادات هامة لدعم اللغة العربية (يجب وضعها قبل تحميل العرض)
        $pdf = \PDF::setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'isFontSubsettingEnabled' => true,
        ])->loadView('reports.customer-purchases-collections-pdf', compact(
            'customers',
            'totalCustomers',
            'totalAllPurchases',
            'totalAllCollections',
            'totalOutstandingBalance',
            'startDate',
            'endDate'
        ));

        return $pdf->download('customer-purchases-collections-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportCustomerPurchasesCollectionsExcel(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $query = Customer::where('shop_id', $shop->id)
            ->with(['invoices' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }, 'cashCollections' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('collection_date', [$startDate, $endDate]);
            }]);

        // Apply filters
        if ($request->filled('branch_id')) {
            $query->whereHas('invoices', function($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            });
        }
        if ($request->filled('payment_method')) {
            $query->whereHas('invoices', function($q) use ($request) {
                $q->where('payment_method', $request->payment_method);
            });
        }
        if ($request->filled('customer_id')) {
            $query->where('id', $request->customer_id);
        }
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $customers = $query->get()->map(function($customer) use ($startDate, $endDate) {
            $salesInvoices = $customer->invoices;
            $cashCollections = $customer->cashCollections;

            $totalInvoices = $salesInvoices->count();
            $totalPurchases = $salesInvoices->sum('total');
            $totalDiscounts = $salesInvoices->sum('discount');
            $totalTaxes = $salesInvoices->sum('tax');
            $netSales = $totalPurchases - $totalDiscounts + $totalTaxes;

            $totalCollected = $cashCollections->sum('amount');
            $cashCollected = $cashCollections->where('collection_date', '>=', $startDate)
                ->where('collection_date', '<=', $endDate)
                ->sum('amount');
            $electronicCollected = 0;
            $adjustments = 0;

            $balance = $netSales - $totalCollected;
            $balanceStatus = $balance > 0 ? 'debtor' : ($balance < 0 ? 'creditor' : 'balanced');

            $averageInvoiceValue = $totalInvoices > 0 ? $netSales / $totalInvoices : 0;
            $lastPurchaseDate = $salesInvoices->max('created_at') ? Carbon::parse($salesInvoices->max('created_at')) : null;
            $lastCollectionDate = $cashCollections->max('collection_date') ? Carbon::parse($cashCollections->max('collection_date')) : null;

            return [
                'customer' => $customer,
                'total_invoices' => $totalInvoices,
                'total_purchases' => $totalPurchases,
                'total_discounts' => $totalDiscounts,
                'total_taxes' => $totalTaxes,
                'net_sales' => $netSales,
                'total_collected' => $totalCollected,
                'cash_collected' => $cashCollected,
                'electronic_collected' => $electronicCollected,
                'adjustments' => $adjustments,
                'balance' => $balance,
                'balance_status' => $balanceStatus,
                'average_invoice_value' => $averageInvoiceValue,
                'last_purchase_date' => $lastPurchaseDate,
                'last_collection_date' => $lastCollectionDate,
            ];
        });

        // Sorting
        $sortBy = $request->get('sort_by', 'name');
        $sortDirection = $request->get('sort_direction', 'asc');

        $customers = $customers->sortBy(function($item) use ($sortBy) {
            switch ($sortBy) {
                case 'highest_debt':
                    return $item['balance'];
                case 'highest_purchases':
                    return -$item['net_sales'];
                case 'highest_collections':
                    return -$item['total_collected'];
                case 'name':
                default:
                    return $item['customer']->name;
            }
        }, SORT_REGULAR, $sortDirection === 'desc');

        if ($customers->count() == 1) {
            $customerData = $customers->first();
            $filename = 'customer-' . $customerData['customer']->name . '-details-' . now()->format('Y-m-d') . '.csv';
            $callback = function() use ($customerData) {
                if (ob_get_length()) ob_end_clean();
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

                // Customer Details
                fputcsv($file, ['تفاصيل العميل']);
                fputcsv($file, ['الاسم', 'رقم الهاتف', 'عدد الفواتير', 'إجمالي المشتريات', 'إجمالي الخصومات', 'صافي المبيعات', 'إجمالي التحصيلات', 'الرصيد', 'آخر شراء', 'آخر تحصيل']);
                fputcsv($file, [
                    $customerData['customer']->name,
                    $customerData['customer']->phone ?? 'غير محدد',
                    $customerData['total_invoices'],
                    number_format($customerData['total_purchases'], 2),
                    number_format($customerData['total_discounts'], 2),
                    number_format($customerData['net_sales'], 2),
                    number_format($customerData['total_collected'], 2),
                    number_format($customerData['balance'], 2),
                    $customerData['last_purchase_date'] ? $customerData['last_purchase_date']->format('Y-m-d') : 'لا توجد',
                    $customerData['last_collection_date'] ? $customerData['last_collection_date']->format('Y-m-d') : 'لا توجد',
                ]);

                // Empty line
                fputcsv($file, []);

                // Invoices
                fputcsv($file, ['الفواتير']);
                fputcsv($file, ['رقم الفاتورة', 'تاريخ الفاتورة', 'الفرع', 'إجمالي الفاتورة', 'الخصم', 'الضريبة', 'صافي الفاتورة', 'طريقة الدفع']);
                foreach ($customerData['customer']->invoices as $invoice) {
                    fputcsv($file, [
                        $invoice->id,
                        \Carbon\Carbon::parse($invoice->created_at)->format('Y-m-d'),
                        $invoice->branch->name ?? 'غير محدد',
                        number_format($invoice->total, 2),
                        number_format($invoice->discount, 2),
                        number_format($invoice->tax, 2),
                        number_format($invoice->total - $invoice->discount + $invoice->tax, 2),
                        $invoice->payment_method == 'cash' ? 'نقدي' : ($invoice->payment_method == 'card' ? 'بطاقة' : 'تحويل بنكي')
                    ]);
                }

                // Empty line
                fputcsv($file, []);

                // Invoice Items
                fputcsv($file, ['محتويات الفواتير']);
                fputcsv($file, ['رقم الفاتورة', 'المنتج', 'الكمية', 'السعر', 'الإجمالي']);
                foreach ($customerData['customer']->invoices as $invoice) {
                    foreach ($invoice->items as $item) {
                        fputcsv($file, [
                            $invoice->id,
                            $item->inventory->name ?? 'غير محدد',
                            $item->quantity,
                            number_format($item->price, 2),
                            number_format($item->total, 2)
                        ]);
                    }
                }

                // Empty line
                fputcsv($file, []);

                // Collections
                fputcsv($file, ['التحصيلات']);
                fputcsv($file, ['تاريخ التحصيل', 'المبلغ', 'طريقة التحصيل', 'ملاحظات']);
                foreach ($customerData['customer']->cashCollections as $collection) {
                    fputcsv($file, [
                        $collection->collection_date->format('Y-m-d'),
                        number_format($collection->amount, 2),
                        $collection->collection_method == 'cash' ? 'نقدي' : ($collection->collection_method == 'bank_transfer' ? 'تحويل بنكي' : 'أخرى'),
                        $collection->notes ?? 'لا توجد'
                    ]);
                }

                fclose($file);
            };
        } else {
            $filename = 'customer-purchases-collections-' . now()->format('Y-m-d') . '.csv';
            $callback = function() use ($customers) {
                if (ob_get_length()) ob_end_clean();
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

                // CSV headers
                fputcsv($file, [
                    'اسم العميل',
                    'رقم الهاتف',
                    'عدد الفواتير',
                    'إجمالي المشتريات',
                    'إجمالي الخصومات',
                    'صافي المبيعات',
                    'إجمالي التحصيلات',
                    'الرصيد',
                    'متوسط قيمة الفاتورة',
                    'آخر شراء',
                    'آخر تحصيل'
                ]);

                // CSV data
                foreach ($customers as $customerData) {
                    fputcsv($file, [
                        $customerData['customer']->name,
                        $customerData['customer']->phone ?? 'غير محدد',
                        $customerData['total_invoices'],
                        number_format($customerData['total_purchases'], 2),
                        number_format($customerData['total_discounts'], 2),
                        number_format($customerData['net_sales'], 2),
                        number_format($customerData['total_collected'], 2),
                        number_format($customerData['balance'], 2),
                        number_format($customerData['average_invoice_value'], 2),
                        $customerData['last_purchase_date'] ? $customerData['last_purchase_date']->format('Y-m-d') : 'لا توجد',
                        $customerData['last_collection_date'] ? $customerData['last_collection_date']->format('Y-m-d') : 'لا توجد',
                    ]);
                }

                fclose($file);
            };
        }

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return response()->stream($callback, 200, $headers);
    }

    /**
     * تقرير المشتريات
     */
    public function purchasesReport(Request $request)
    {
        $data = $this->purchasesReportData($request);
        $purchases = $data['purchases']->paginate(50);
        $totalPurchases = $purchases->sum('total');
        $purchaseCount = $purchases->count();
        $suppliers = Supplier::where('shop_id', Auth::user()->shop_id)->get();

        $topSuppliers = Invoice::whereHas('supplier', fn($q) => $q->where('shop_id', Auth::user()->shop_id))
            ->whereBetween('created_at', [$data['startDate'], $data['endDate']])
            ->groupBy('supplier_id')
            ->selectRaw('supplier_id, SUM(total) as total')
            ->orderBy('total', 'desc')
            ->with('supplier')
            ->take(10)
            ->get();

        return view('reports.purchases', compact('purchases', 'totalPurchases', 'purchaseCount', 'suppliers', 'topSuppliers', 'data'));
    }

    /**
     * تقرير الموردين
     */
    public function suppliersReport(Request $request)
    {
        $data = $this->suppliersReportData($request);
        return view('reports.suppliers', $data);
    }

    public function exportSuppliersPdf(Request $request)
    {
        $data = $this->suppliersReportData($request);
        $pdf = \PDF::loadView('reports.suppliers-pdf', $data);
        return $pdf->download('suppliers-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportSuppliersExcel(Request $request)
    {
        $data = $this->suppliersReportData($request);
        $filename = 'suppliers-report-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($data) {
            if (ob_get_length()) ob_end_clean();
            $file = fopen('php://output', 'w');
            fwrite($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            fputcsv($file, ['المورد', 'عدد التعاملات', 'إجمالي التوريد', 'إجمالي المدفوعات', 'المديونية']);

            foreach ($data['suppliers'] as $supplier) {
                fputcsv($file, [
                    $supplier->name,
                    $supplier->transactions_count,
                    number_format($supplier->total_supply ?? 0, 2),
                    number_format($supplier->total_payments ?? 0, 2),
                    number_format($supplier->debt, 2)
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    protected function suppliersReportData(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();
        $supplierId = $request->filled('supplier_id') ? $request->supplier_id : null;

        // Fixed query chaining - using traditional closures for PHP 8.2 compatibility
        $baseQuery = Supplier::where('shop_id', $shop->id)
            ->withCount(['invoices as transactions_count' => function ($q) use ($startDate, $endDate) {
                return $q->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->withSum(['invoices as total_supply' => function ($q) use ($startDate, $endDate) {
                return $q->whereBetween('created_at', [$startDate, $endDate]);
            }], 'total')
            ->withSum(['cashCollections as total_payments' => function ($q) use ($startDate, $endDate) {
                return $q->whereBetween('collection_date', [$startDate, $endDate]);
            }], 'amount');

        $suppliersQuery = $supplierId 
            ? $baseQuery->where('id', $supplierId) 
            : $baseQuery;

        $suppliers = $suppliersQuery->paginate(50);

        // Calculate debt for each supplier AFTER fetching
        $suppliers->getCollection()->transform(function ($supplier) {
            $supplier->debt = ($supplier->total_supply ?? 0) - ($supplier->total_payments ?? 0);
            return $supplier;
        });

        $query = Invoice::whereHas('supplier', fn($q) => $q->where('shop_id', $shop->id))
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($supplierId) {
            $query->where('supplier_id', $supplierId);
        }

        $invoices = $query->with('supplier', 'items')->get();
        $totalTransactions = $invoices->count();
        $totalSupplyAmount = $invoices->sum('total');

        $topSuppliers = Supplier::where('shop_id', $shop->id)
            ->whereHas('invoices', fn($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
            ->withSum(['invoices' => fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])], 'total')
            ->orderByDesc('invoices_sum_total')
            ->take(10)
            ->get();

        return compact('suppliers', 'totalTransactions', 'totalSupplyAmount', 'topSuppliers', 'startDate', 'endDate');
    }

    public function exportPurchasesPdf(Request $request)
    {
        $data = $this->purchasesReportData($request);
        $purchases = $data['purchases']->get(); // Execute query to get collection
        $startDate = $data['startDate'];
        $endDate = $data['endDate'];

        $totalPurchases = $purchases->sum('total');
        $purchaseCount = $purchases->count();

        $pdf = \PDF::loadView('reports.purchases-pdf', compact('purchases', 'totalPurchases', 'purchaseCount', 'startDate', 'endDate'));
        return $pdf->download('purchases-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportPurchasesExcel(Request $request)
    {
        $data = $this->purchasesReportData($request);
        $purchases = $data['purchases']->get();

        if ($purchases->isEmpty()) {
            return redirect()->back()->with('error', 'لا يوجد بيانات للتصدير');
        }

        $filename = 'purchases-report-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($purchases) {
            if (ob_get_length()) ob_end_clean();
            $file = fopen('php://output', 'w');
            fwrite($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM لدعم اللغة العربية

            fputcsv($file, ['رقم الطلب', 'المورد', 'التاريخ', 'الإجمالي']);

            foreach ($purchases as $purchase) {
                fputcsv($file, [$purchase->id, $purchase->supplier->name ?? 'غير محدد', $purchase->created_at->format('Y-m-d'), number_format($purchase->total, 2)]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    protected function purchasesReportData(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();
        $supplierId = $request->filled('supplier_id') ? $request->supplier_id : null;

        $query = Invoice::whereHas('supplier', fn($q) => $q->where('shop_id', $shop->id))
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($supplierId) {
            $query->where('supplier_id', $supplierId);
        }

        return ['purchases' => $query->with('supplier', 'items'), 'startDate' => $startDate, 'endDate' => $endDate];
    }

    /**
     * تقرير العملاء
     */
    public function customersReport(Request $request)
    {
        $user = Auth::user();
        $shop = $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        // Top customers by sales
        $topCustomers = SalesInvoice::where('shop_id', $shop->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('customer_id')
            ->selectRaw('customer_id, SUM(total) as total_sales, COUNT(*) as invoice_count')
            ->orderBy('total_sales', 'desc')
            ->with('customer')
            ->take(20)
            ->get();

        // Inactive customers (no sales last 6 months)
        $inactiveCustomers = Customer::where('shop_id', $shop->id)
            ->whereDoesntHave('salesInvoices', fn($q) => $q->where('created_at', '>=', Carbon::now()->subMonths(6)))
            ->get();

        // Debt summary already in customerDebts

        return view('reports.customers', compact('topCustomers', 'inactiveCustomers', 'startDate', 'endDate'));
    }

    /**
     * تصدير تقرير العملاء Excel
     */
    public function exportCustomersExcel(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $topCustomersQuery = SalesInvoice::where('shop_id', $shop->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('customer_id')
            ->selectRaw('customer_id, SUM(total) as total_sales, COUNT(*) as invoice_count')
            ->orderBy('total_sales', 'desc');

        $topCustomers = $topCustomersQuery->with('customer')->get();

        if ($topCustomers->isEmpty()) {
            return redirect()->back()->with('error', 'لا يوجد بيانات للتصدير');
        }

        $filename = 'customers-report-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($topCustomers) {
            if (ob_get_length()) ob_end_clean();
            $file = fopen('php://output', 'w');
            fwrite($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            fputcsv($file, ['العميل', 'إجمالي المبيعات', 'عدد الفواتير']);

            foreach ($topCustomers as $customerData) {
                fputcsv($file, [
                    $customerData->customer->name ?? 'عميل مجهول',
                    number_format($customerData->total_sales, 2),
                    $customerData->invoice_count
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * تقرير المصروفات
     */
    public function expensesReport(Request $request)

    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $query = Expense::where('shop_id', $shop->id)
            ->with(['category', 'branch', 'creator'])
            ->whereBetween('expense_date', [$startDate, $endDate]);

        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }

        $expenses = $query->orderBy('expense_date', 'desc')->paginate(50);

        $totalExpenses = $expenses->sum('amount');

        $categories = ExpenseCategory::active()->get();

        $categoryTotals = [];
        foreach ($categories as $category) {
            $total = Expense::where('shop_id', $shop->id)
                ->where('expense_category_id', $category->id)
                ->whereBetween('expense_date', [$startDate, $endDate])
                ->sum('amount');
            $categoryTotals[] = $total;
        }

        return view('reports.expenses', compact('expenses', 'categories', 'totalExpenses', 'categoryTotals', 'startDate', 'endDate'));
    }

    /**
     * بيانات تقرير المصروفات (مشتركة للـ PDF/Excel)
     */
    protected function expensesReportData(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $query = Expense::where('shop_id', $shop->id)
            ->with(['category', 'branch', 'creator'])
            ->whereBetween('expense_date', [$startDate, $endDate]);

        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }

        $expenses = $query->orderBy('expense_date', 'desc')->get();

        $totalExpenses = $expenses->sum('amount');
        $categories = ExpenseCategory::active()->get();

        $categoryTotals = [];
        foreach ($categories as $category) {
            $total = Expense::where('shop_id', $shop->id)
                ->where('expense_category_id', $category->id)
                ->whereBetween('expense_date', [$startDate, $endDate])
                ->sum('amount');
            $categoryTotals[] = $total;
        }

        return compact('expenses', 'categories', 'totalExpenses', 'categoryTotals', 'startDate', 'endDate');
    }

    public function exportExpensesPdf(Request $request)
    {
        $data = $this->expensesReportData($request);

        $pdf = \PDF::loadView('reports.expenses-pdf', $data);
        return $pdf->download('expenses-report-' . now()->format('Y-m-d') . '.pdf');
    }



    public function exportExpensesExcel(Request $request)
    {
        $data = $this->expensesReportData($request);
        $expenses = $data['expenses'];
        
        if ($expenses->isEmpty()) {
            return redirect()->back()->with('error', 'لا يوجد بيانات للتصدير');
        }

        $filename = 'expenses-report-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($expenses) {
            if (ob_get_length()) ob_end_clean();
            $file = fopen('php://output', 'w');
            fwrite($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            fputcsv($file, ['التاريخ', 'نوع المصروف', 'المبلغ', 'المستفيد', 'الوصف', 'الفرع', 'طريقة الدفع']);

            foreach ($expenses as $expense) {
                fputcsv($file, [
                    $expense->expense_date->format('Y-m-d'),
                    $expense->category->name_ar ?? 'غير محدد',
                    number_format($expense->amount, 2),
                    $expense->beneficiary ?? 'غير محدد',
                    $expense->notes ?? '',
                    $expense->branch->name ?? 'غير محدد',
                    $expense->payment_method ?? 'غير محدد'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * بيانات تقرير المرتجعات (مشتركة للـ PDF/Excel)
     */
protected function returnsReportData(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();
        $customerId = $request->filled('customer_id') ? $request->customer_id : null;
        $ignoreMonthly = $request->filled('ignore_monthly') && $request->ignore_monthly == '1';

        $query = SalesReturn::where('shop_id', $shop->id)
            ->with(['customer', 'items.inventory'])
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($ignoreMonthly) {
            $query->where('reason', 'NOT LIKE', '%شهري%');
        }

        if ($customerId) {
            $query->where('customer_id', $customerId);
        }

        $returns = $query->latest()->get();
        $totalReturns = $returns->sum(fn($r) => $r->total_return_amount ?? 0);
        $customers = Customer::where('shop_id', $shop->id)->get();

        // FIXED: Safe top customers query - direct stdClass property access
        $topCustomersQuery = DB::table('sales_returns')
            ->selectRaw('
                customer_id, 
                SUM(COALESCE(total_return_amount, 0)) as total_returns, 
                COUNT(*) as return_count,
                AVG(COALESCE(total_return_amount, 0)) as avg_return
            ')
            ->where('shop_id', $shop->id)
            ->whereNotNull('customer_id')
            ->where('customer_id', '>', 0)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('customer_id')
            ->orderBy('total_returns', 'desc')
            ->limit(10);

        $topCustomersRaw = $topCustomersQuery->get();
        $customerIds = $topCustomersRaw->pluck('customer_id')->filter(fn($id) => $id > 0);
        $customersMap = Customer::whereIn('id', $customerIds)->get()->keyBy('id');

        $topCustomers = $topCustomersRaw->map(function ($row) use ($customersMap) {
            $customerId = (int) $row->customer_id;
            $customer = $customersMap->get($customerId) ?? null;
            
            $obj = new \stdClass();
            $obj->customer_id = $customerId;
            $obj->total_returns = (float) ($row->total_returns ?? 0);
            $obj->return_count = (int) ($row->return_count ?? 0);
            $obj->avg_return = (float) ($row->avg_return ?? 0);
            $obj->customer = $customer ?? (object)['name' => 'غير محدد', 'phone' => ''];
            return $obj;
        });

// Chart 1: Returns by week
        $returnsByWeek = SalesReturn::where('shop_id', $shop->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('YEARWEEK(created_at, 1) as week, SUM(COALESCE(total_return_amount, 0)) as total')
            ->groupBy('week')
            ->orderBy('week')
            ->get()
            ->map(function ($item) {
                $weekParts = explode('-', $item->week ?? '');
                $year = $weekParts[0] ?? date('Y');
                $weekNum = $weekParts[1] ?? 1;
                $monday = Carbon::createFromDate((int)$year, 1, 4)->startOfWeek()->addWeeks((int)$weekNum - 1);
                return [
                    'week' => $monday->format('Y-m-d'),
                    'total' => (float) ($item->total ?? 0)
                ];
            });

// FIXED: Safe reasons distribution - direct stdClass property access
        $reasonsDistribution = DB::table('sales_returns')
            ->selectRaw('COALESCE(reason, \'غير محدد\') as reason, COUNT(*) as count, SUM(COALESCE(total_return_amount, 0)) as total')
            ->where('shop_id', $shop->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('reason')
            ->orderBy('total', 'desc')
            ->limit(7)
            ->get()
            ->map(function ($row) {
                $obj = new \stdClass();
                $obj->label = $row->reason ?? 'غير محدد';
                $obj->count = (int) ($row->count ?? 0);
                $obj->total = (float) ($row->total ?? 0);
                return $obj;
            });


// Chart 3: Monthly trend (last 12 months)
        $monthlyTrend = collect([]);
        $current = clone $endDate;
        $current->modify('first day of this month');
        for ($i = 11; $i >= 0; $i--) {
            $monthStart = $current->copy()->subMonths($i);
            $monthEnd = $monthStart->copy()->addMonth()->subDay();
            $total = SalesReturn::where('shop_id', $shop->id)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('total_return_amount');
            $monthlyTrend->push([
                'month' => $monthStart->format('Y-m'),
                'total' => (float) ($total ?? 0)
            ]);
        }

        return compact(
            'returns', 
            'totalReturns', 
            'customers', 
            'topCustomers', 
            'startDate', 
            'endDate',
            'returnsByWeek',
            'reasonsDistribution',
            'monthlyTrend',
            'ignoreMonthly'
        );
    }

    /**
     * تقرير المرتجعات
     */
    public function returnsReport(Request $request)
    {
        $data = $this->returnsReportData($request);
        
        $shop = Auth::user()->shop;
        $returnsQuery = SalesReturn::where('shop_id', $shop->id)
            ->with(['customer', 'items.inventory']);
        
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();
        $customerId = $request->filled('customer_id') ? $request->customer_id : null;
        $ignoreMonthly = $request->filled('ignore_monthly') && $request->ignore_monthly == '1';
        
        if ($startDate) $returnsQuery->whereBetween('created_at', [$startDate, $endDate]);
        if ($customerId) $returnsQuery->where('customer_id', $customerId);
        if ($ignoreMonthly) $returnsQuery->where('reason', 'NOT LIKE', '%شهري%');
        
        $data['returns'] = $returnsQuery->latest()->paginate(50);
        $data['ignoreMonthly'] = $ignoreMonthly;

        // Calculate additional KPIs for dashboard
        // Safe KPIs calculation with null checks
        $data['returnCount'] = $data['returns']->count();
        $data['avgReturn'] = $data['returns']->count() > 0 ? $data['totalReturns'] / $data['returns']->count() : 0;
        $data['topCustomerName'] = $data['topCustomers']->first()?->customer?->name ?? 'لا يوجد';

        return view('reports.returns', $data);
    }

    /**
     * تصدير تقرير المرتجعات PDF
     */
    public function exportReturnsPdf(Request $request)
    {
        $data = $this->returnsReportData($request);
        
        if ($data['returns']->isEmpty()) {
            return redirect()->back()->with('error', 'لا يوجد بيانات للتصدير');
        }

        $pdf = \PDF::loadView('reports.returns-pdf', $data);
        return $pdf->download('returns-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * تصدير تقرير المرتجعات Excel
     */
    public function exportReturnsExcel(Request $request)
    {
        $data = $this->returnsReportData($request);
        $returns = $data['returns'];
        
        if ($returns->isEmpty()) {
            return redirect()->back()->with('error', 'لا يوجد بيانات للتصدير');
        }

        $filename = 'returns-report-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($returns, $data) {
            if (ob_get_length()) ob_end_clean();
            $file = fopen('php://output', 'w');
            fwrite($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            fputcsv($file, ['رقم المرتجع', 'العميل', 'التاريخ', 'القيمة', 'السبب', 'الفاتورة الأصلية']);

            foreach ($returns as $return) {
                fputcsv($file, [
                    $return->id,
                    $return->customer->name ?? 'غير محدد',
                    $return->created_at->format('Y-m-d'),
                    number_format($return->total ?? 0, 2),
                    $return->reason ?? 'غير محدد',
                    $return->original_invoice_id ?? 'غير محدد'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * تقرير حركة الصندوق (Cash Flow)
     */
    public function cashFlowReport(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        // Inflows: Sales cash payments + Customer collections
        $salesCash = SalesInvoice::where('shop_id', $shop->id)
            ->where('payment_method', 'cash')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(total) as amount')
            ->groupBy('date')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'date' => $item->date,
                    'type' => 'مبيعات نقدية',
                    'amount' => (float) $item->amount
                ];
            });

        $collections = CashCollection::where('shop_id', $shop->id)
            ->whereBetween('collection_date', [$startDate, $endDate])
            ->selectRaw('DATE(collection_date) as date, SUM(amount) as amount')
            ->groupBy('date')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'date' => $item->date,
                    'type' => 'تحصيلات عملاء',
                    'amount' => (float) $item->amount
                ];
            });

        $inflows = $salesCash->concat($collections)->groupBy('date')->map(function ($items) {
            return (object) [
                'date' => $items->keys()->first(),
                'type' => collect($items)->pluck('type')->implode(', '),
                'amount' => collect($items)->sum('amount')
            ];
        })->values();

        // Outflows: Expenses + Purchases (cash/transfer)
        $expenses = Expense::where('shop_id', $shop->id)
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->selectRaw('DATE(expense_date) as date, SUM(amount) as amount')
            ->groupBy('date')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'date' => $item->date,
                    'type' => 'مصروفات',
                    'amount' => (float) $item->amount
                ];
            });

        $purchases = Invoice::whereHas('supplier', fn($q) => $q->where('shop_id', $shop->id))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(total) as amount')
            ->groupBy('date')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'date' => $item->date,
                    'type' => 'مشتريات',
                    'amount' => (float) $item->amount
                ];
            });

        $outflows = $expenses->concat($purchases)->groupBy('date')->map(function ($items) {
            return (object) [
                'date' => $items->keys()->first(),
                'type' => collect($items)->pluck('type')->implode(', '),
                'amount' => collect($items)->sum('amount')
            ];
        })->values();

        $totalIn = $inflows->sum('amount');
        $totalOut = $outflows->sum('amount');
        $balance = $totalIn - $totalOut;

        return view('reports.cash-flow', compact('inflows', 'outflows', 'totalIn', 'totalOut', 'balance', 'startDate', 'endDate'));
    }

    /**
     * تصدير تقرير حركة الصندوق PDF
     */
    public function exportCashFlowPdf(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        // Reuse logic from cashFlowReport
        $salesCash = SalesInvoice::where('shop_id', $shop->id)
            ->where('payment_method', 'cash')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $collections = CashCollection::where('shop_id', $shop->id)
            ->whereBetween('collection_date', [$startDate, $endDate])
            ->get();

        $expenses = Expense::where('shop_id', $shop->id)
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->get();

        $purchases = Invoice::whereHas('supplier', fn($q) => $q->where('shop_id', $shop->id))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $totalIn = $salesCash->sum('total') + $collections->sum('amount');
        $totalOut = $expenses->sum('amount') + $purchases->sum('total');
        $balance = $totalIn - $totalOut;

        $pdf = \PDF::loadView('reports.cash-flow-pdf', compact('inflows', 'outflows', 'totalIn', 'totalOut', 'balance', 'startDate', 'endDate', 'shop'));
        return $pdf->download('cash-flow-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * تصدير تقرير حركة الصندوق Excel
     */
    public function exportCashFlowExcel(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        // All transactions
        $inflows = [];
        $salesCash = SalesInvoice::where('shop_id', $shop->id)
            ->where('payment_method', 'cash')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
        foreach ($salesCash as $sale) {
            $inflows[] = [
                $sale->created_at->format('Y-m-d'),
                'مبيعات نقدية',
                number_format($sale->total, 2),
                'دخل'
            ];
        }

        $collections = CashCollection::where('shop_id', $shop->id)
            ->whereBetween('collection_date', [$startDate, $endDate])
            ->get();
        foreach ($collections as $coll) {
            $inflows[] = [
                $coll->collection_date->format('Y-m-d'),
                'تحصيلات',
                number_format($coll->amount, 2),
                'دخل'
            ];
        }

        $outflowsData = [];
        $expenses = Expense::where('shop_id', $shop->id)
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->get();
        foreach ($expenses as $exp) {
            $outflowsData[] = [
                $exp->expense_date->format('Y-m-d'),
                'مصروفات',
                number_format($exp->amount, 2),
                'صرف'
            ];
        }

        $purchases = Invoice::whereHas('supplier', fn($q) => $q->where('shop_id', $shop->id))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
        foreach ($purchases as $purch) {
            $outflowsData[] = [
                $purch->created_at->format('Y-m-d'),
                'مشتريات',
                number_format($purch->total, 2),
                'صرف'
            ];
        }

        $allTransactions = array_merge($inflows, $outflowsData);

        $filename = 'cash-flow-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($allTransactions) {
            if (ob_get_length()) ob_end_clean();
            $file = fopen('php://output', 'w');
            fwrite($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['التاريخ', 'النوع', 'المبلغ', 'الاتجاه']);

            foreach ($allTransactions as $row) {
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * التقرير الشامل - تجميع جميع التقارير
     */
    public function comprehensive(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;
        $shopId = $shop->id;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        // ===== المبيعات =====
        $salesQuery = SalesInvoice::where('shop_id', $shopId)
            ->whereBetween('created_at', [$startDate, $endDate]);
        $totalSales = $salesQuery->sum('total');
        $salesCount = $salesQuery->count();
        $paidCount = $salesQuery->where('status', 'paid')->count();
        $unpaidCount = $salesQuery->where('status', 'unpaid')->count();
        $topCustomers = SalesInvoice::where('shop_id', $shopId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('customer_id')
            ->selectRaw('customer_id, SUM(total) as total_sales')
            ->orderBy('total_sales', 'desc')
            ->with('customer')
            ->take(5)
            ->get();

        // ===== المشتريات =====
        $purchasesTotal = Invoice::whereHas('supplier', fn($q) => $q->where('shop_id', $shopId))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total');

        // ===== المخزون =====
        $inventoryQuery = Inventory::where('shop_id', $shopId);
        $totalInventoryValue = $inventoryQuery->sum(DB::raw('quantity * COALESCE(purchase_price, 0)'));
        $lowStockCount = $inventoryQuery->where('quantity', '<=', 10)->count();
        $outOfStockCount = $inventoryQuery->where('quantity', '<=', 0)->count();

        // ===== العملاء =====
        $totalCustomerDebt = Customer::where('shop_id', $shopId)
            ->where('balance', '>', 0)
            ->sum('balance');

        // ===== الموردين =====
        $topSupplierQuery = Invoice::whereHas('supplier', fn($q) => $q->where('shop_id', $shopId))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('supplier_id')
            ->selectRaw('supplier_id, SUM(total) as total')
            ->orderBy('total', 'desc')
            ->take(1)
            ->with('supplier')
            ->first();

        // ===== المصروفات =====
        $totalExpenses = Expense::where('shop_id', $shopId)
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->sum('amount');

        // ===== المرتجعات =====
        $totalReturns = SalesReturn::where('shop_id', $shopId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_return_amount');

        // ===== الرواتب =====
        $totalSalaries = Payslip::whereHas('employee', fn($q) => $q->where('shop_id', $shopId))
            ->whereBetween('paid_date', [$startDate, $endDate])
            ->sum('net_salary');

        // ===== حركة الصندوق =====
        $netCash = $totalSales - $totalExpenses - $purchasesTotal + $totalCustomerDebt; // Simplified

        // ===== الرسوم البيانية =====
        $salesTrend = SalesInvoice::where('shop_id', $shopId)
            ->whereBetween('created_at', [$startDate->copy()->subMonth(), $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(total) as daily_total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topCategories = SalesInvoiceItem::join('inventories', 'sales_invoice_items.inventory_id', '=', 'inventories.id')
            ->join('sales_invoices', 'sales_invoice_items.sales_invoice_id', '=', 'sales_invoices.id')
            ->where('sales_invoices.shop_id', $shopId)
            ->whereBetween('sales_invoices.created_at', [$startDate, $endDate])
            ->groupBy('inventories.category_id')
            ->selectRaw('inventories.category_id, SUM(sales_invoice_items.total) as category_total')
            ->with('inventory.category')
            ->orderBy('category_total', 'desc')
            ->take(5)
            ->get();

        return view('reports.comprehensive', compact(
            'startDate', 'endDate',
            'totalSales', 'salesCount', 'paidCount', 'unpaidCount', 'topCustomers',
            'purchasesTotal',
            'totalInventoryValue', 'lowStockCount', 'outOfStockCount',
            'totalCustomerDebt',
            'topSupplierQuery',
            'totalExpenses',
            'totalReturns',
            'totalSalaries',
            'netCash',
            'salesTrend',
            'topCategories'
        ));
    }

    /**
     * تصدير التقرير الشامل Excel
     */
    public function exportComprehensiveExcel(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;
        $shopId = $shop->id;

        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        // Same data as comprehensive view
        $salesQuery = SalesInvoice::where('shop_id', $shopId)
            ->whereBetween('created_at', [$startDate, $endDate]);
        $invoices = $salesQuery->with(['customer', 'employee', 'branch'])->latest()->get();

        $filename = 'comprehensive-report-' . now()->format('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($invoices, $startDate, $endDate, $shop) {
            if (ob_get_length()) ob_end_clean();
            $file = fopen('php://output', 'w');
            fwrite($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            // Section 1: Summary
            fputcsv($file, ['=== التقرير الشامل ===']);
            fputcsv($file, ['الفترة:', $startDate->format('Y-m-d') . ' إلى ' . $endDate->format('Y-m-d')]);
            fputcsv($file, ['المتجر:', $shop->name]);
            fputcsv($file, []);

            // Section 2: الفواتير
            fputcsv($file, ['=== الفواتير ===']);
            fputcsv($file, ['رقم', 'التاريخ', 'العميل', 'الموظف', 'الفرع', 'الإجمالي', 'الحالة']);
            foreach ($invoices->take(100) as $invoice) { // Limit for Excel
                fputcsv($file, [
                    $invoice->id,
                    $invoice->created_at->format('Y-m-d'),
                    $invoice->customer->name ?? 'غير محدد',
                    $invoice->employee->user->name ?? 'غير محدد',
                    $invoice->branch->name ?? 'غير محدد',
                    number_format($invoice->total, 2),
                    $invoice->status ?? 'غير محدد'
                ]);
            }
            fputcsv($file, ['إجمالي الفواتير: ' . $invoices->count()]);
            fputcsv($file, ['إجمالي المبيعات: ' . number_format($invoices->sum('total'), 2)]);
            fputcsv($file, []);

            // Add more sections as needed...
            fputcsv($file, ['=== نهاية التقرير ===']);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Export stubs...
}







    
    
    


    
    
