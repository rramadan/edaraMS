<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SupplierController;

Route::get('/', function () {   
    return view('welcome');
})->name('home');       

// Diagnostic route to test GET routing
Route::match(['GET', 'POST'], '/debug-root', function () {
    return response('Diagnostic: GET /debug-root works! Method: ' . request()->method() . ' | User: ' . (auth()->check() ? auth()->user()->name : 'Guest'));
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/verify-otp', [RegisterController::class, 'showOtpForm'])->name('verify-otp');
    Route::post('/verify-otp', [RegisterController::class, 'verifyOtp']);

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/forgot-password', [LoginController::class, 'showForgotPasswordForm'])->name('forgot-password');
    Route::post('/forgot-password', [LoginController::class, 'sendResetLink'])->name('forgot-password.send');
    Route::get('/reset-password', [LoginController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [LoginController::class, 'resetPassword']);
});

Route::middleware('auth')->group(function () {
    Route::match(['get', 'post'], '/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::get('/online-store/dashboard', [\App\Http\Controllers\OnlineStoreController::class, 'dashboard'])->name('online-store.dashboard');
    Route::post('/online-store/dashboard/orders/{order}/status', [\App\Http\Controllers\OnlineStoreController::class, 'updateOrderStatus'])->name('online-store.dashboard.update-order-status');
    Route::get('/online-store/settings', [\App\Http\Controllers\OnlineStoreController::class, 'settings'])->name('online-store.settings');
    Route::post('/online-store/settings', [\App\Http\Controllers\OnlineStoreController::class, 'updateSettings'])->name('online-store.settings.update');

    // Shop routes
    Route::resource('shops', \App\Http\Controllers\ShopController::class);

    // Branch routes
    Route::resource('branches', \App\Http\Controllers\BranchController::class);

    // User routes
    Route::resource('users', \App\Http\Controllers\UserController::class);

    // Role routes
    Route::resource('roles', \App\Http\Controllers\RoleController::class);

    // Customer routes
    Route::resource('customers', \App\Http\Controllers\CustomerController::class);
    Route::get('customers/{customer}/account-statement', [\App\Http\Controllers\CustomerController::class, 'showAccountStatement'])->name('customers.account-statement');
    Route::get('customers/{customer}/cash-collections', [\App\Http\Controllers\CustomerController::class, 'cashCollections'])->name('customers.cash-collections');
    Route::match(['get', 'post'], 'customers/cash-collections/{collection}/print', [\App\Http\Controllers\CustomerController::class, 'printCashCollectionReceipt'])->name('customers.print-cash-collection');
    Route::delete('customers/cash-collections/{collection}', [\App\Http\Controllers\CustomerController::class, 'deleteCashCollection'])->name('customers.delete-cash-collection');
    Route::get('customers/{customer}/print-cash-collection', function (\App\Models\Customer $customer) {
        return redirect()->route('customers.show', $customer)->with('error', 'يرجى استخدام النموذج لطباعة إيصال التحصيل النقدي.');
    });
    Route::post('customers/{customer}/print-cash-collection', [\App\Http\Controllers\CustomerController::class, 'printCashCollection'])->name('customers.print-cash-collection-form');

    // Supplier Letters routes
    Route::get('suppliers/letters', [\App\Http\Controllers\SupplierLetterController::class, 'index'])->name('suppliers.letters');
    Route::post('suppliers/letters', [\App\Http\Controllers\SupplierLetterController::class, 'store'])->name('suppliers.letters.store');
    Route::get('suppliers/letters/all', [\App\Http\Controllers\SupplierLetterController::class, 'all'])->name('suppliers.letters.all');
    Route::patch('suppliers/letters/{letter}', [\App\Http\Controllers\SupplierLetterController::class, 'update'])->name('suppliers.letters.update');
    Route::get('suppliers/letters/{letter}/print', [\App\Http\Controllers\SupplierLetterController::class, 'print'])->name('suppliers.letters.print');
    Route::delete('suppliers/letters/{letter}', [\App\Http\Controllers\SupplierLetterController::class, 'destroy'])->name('suppliers.letters.destroy');
    
    // AJAX routes for supplier letters
    Route::get('suppliers/letters/get-supplier-data', [\App\Http\Controllers\SupplierLetterController::class, 'getSupplierData'])->name('suppliers.letters.get-supplier-data');
    Route::get('suppliers/letters/suppliers-by-bank', [\App\Http\Controllers\SupplierLetterController::class, 'getSuppliersByBank'])->name('suppliers.letters.suppliers-by-bank');

    // Supplier routes
    Route::resource('suppliers', SupplierController::class);
    Route::get('suppliers/{supplier}/cash-collections', [\App\Http\Controllers\SupplierController::class, 'cashCollections'])->name('suppliers.cash-collections');
    Route::get('suppliers/{supplier}/add-cash-collection', [\App\Http\Controllers\SupplierController::class, 'addCashCollection'])->name('suppliers.add-cash-collection');
    Route::post('suppliers/{supplier}/add-cash-collection', [\App\Http\Controllers\SupplierController::class, 'storeCashCollection'])->name('suppliers.add-cash-collection.store');
    Route::get('suppliers/cash-collections/{collection}/print', [\App\Http\Controllers\SupplierController::class, 'printCashCollectionReceipt'])->name('suppliers.print-cash-collection');
    Route::delete('suppliers/cash-collections/{collection}', [\App\Http\Controllers\SupplierController::class, 'deleteCashCollection'])->name('suppliers.delete-cash-collection');
    Route::get('suppliers/{supplier}/print-supplier-cash-collection', function (\App\Models\Supplier $supplier) {
        return redirect()->route('suppliers.show', $supplier)->with('error', 'يرجى استخدام النموذج لطباعة إيصال التحصيل النقدي.');
    });
    Route::post('suppliers/{supplier}/print-supplier-cash-collection', [\App\Http\Controllers\SupplierController::class, 'printCashCollection'])->name('suppliers.print-supplier-cash-collection');

    // Inventory routes
    Route::resource('inventories', \App\Http\Controllers\InventoryController::class);
    Route::post('inventories/{inventory}/quick-update', [\App\Http\Controllers\InventoryController::class, 'quickUpdate'])->name('inventories.quick-update');

// Inventory API routes (for AJAX autocomplete and auto-create)
Route::get('api/inventories/search', [\App\Http\Controllers\Api\InventoryApiController::class, 'search'])->name('api.inventories.search');
Route::post('api/inventories/search-or-create', [\App\Http\Controllers\Api\InventoryApiController::class, 'searchOrCreate'])->name('api.inventories.search-or-create');
Route::get('api/inventories/categories', [\App\Http\Controllers\Api\InventoryApiController::class, 'categories'])->name('api.inventories.categories');

    // Product Units / Multi-Unit AJAX routes
    Route::get('api/inventories/{inventory}/units', [\App\Http\Controllers\ProductUnitController::class, 'getUnits'])->name('api.inventory.units');
    Route::get('api/product-units/{product_unit}', [\App\Http\Controllers\ProductUnitController::class, 'getUnit'])->name('api.product-unit.show');
    Route::post('api/product-units/validate-stock', [\App\Http\Controllers\ProductUnitController::class, 'validateStock'])->name('api.product-units.validate-stock');

    // Unit routes
    Route::get('units/create', [\App\Http\Controllers\UnitController::class, 'create'])->name('units.create');
    Route::post('units', [\App\Http\Controllers\UnitController::class, 'store'])->name('units.store');
    Route::get('units/{unit}/edit', [\App\Http\Controllers\UnitController::class, 'edit'])->name('units.edit');
    Route::put('units/{unit}', [\App\Http\Controllers\UnitController::class, 'update'])->name('units.update');
    Route::delete('units/{unit}', [\App\Http\Controllers\UnitController::class, 'destroy'])->name('units.destroy');

    // Category routes
    Route::resource('categories', \App\Http\Controllers\CategoryController::class);

    // Invoice routes
    Route::resource('invoices', \App\Http\Controllers\InvoiceController::class);
    Route::get('invoices/{invoice}/print', [\App\Http\Controllers\InvoiceController::class, 'print'])->name('invoices.print');
    Route::resource('sales-invoices', \App\Http\Controllers\SalesInvoiceController::class);
    Route::post('sales-invoices/customer-info', [\App\Http\Controllers\SalesInvoiceController::class, 'getCustomerInfo'])->name('sales-invoices.customer-info');
    Route::get('sales-invoices/{sales_invoice}/print', [\App\Http\Controllers\SalesInvoiceController::class, 'print'])->name('sales-invoices.print');

    // Sales Return routes
    Route::resource('sales-returns', \App\Http\Controllers\SalesReturnController::class);
    Route::get('sales-invoices/{sales_invoice}/create-return', [\App\Http\Controllers\SalesReturnController::class, 'create'])->name('sales-returns.create-from-invoice');
    Route::get('sales-returns/{sales_return}/print', [\App\Http\Controllers\SalesReturnController::class, 'print'])->name('sales-returns.print');
    Route::get('sales-returns/{sales_return}/export-pdf', [\App\Http\Controllers\SalesReturnController::class, 'exportPdf'])->name('sales-returns.export-pdf');

    // Report routes
    Route::get('reports/sales', [\App\Http\Controllers\ReportController::class, 'salesReports'])->name('reports.sales');
    Route::get('reports/profits-losses', [\App\Http\Controllers\ReportController::class, 'profitsAndLosses'])->name('reports.profits-losses');
    Route::get('reports/inventory', [\App\Http\Controllers\ReportController::class, 'inventoryReports'])->name('reports.inventory');
    Route::get('reports/best-selling', [\App\Http\Controllers\ReportController::class, 'bestSellingProducts'])->name('reports.best-selling');
    Route::get('reports/expiry', [\App\Http\Controllers\ReportController::class, 'expiryReport'])->name('reports.expiry');
    Route::get('reports/expiry/export-excel', [\App\Http\Controllers\ReportController::class, 'exportExpiryExcel'])->name('reports.expiry.export-excel');
    Route::get('reports/expiry/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportExpiryPdf'])->name('reports.expiry.export-pdf');
    Route::get('reports/expiry/notify', [\App\Http\Controllers\ReportController::class, 'sendExpiryNotifications'])->name('reports.expiry.notify');
    Route::get('reports/expiry/notify-auto', [\App\Http\Controllers\ReportController::class, 'sendExpiryNotificationsAjax'])->name('reports.expiry.notify-auto');
    Route::get('notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('reports/by-branch', [\App\Http\Controllers\ReportController::class, 'reportsByBranch'])->name('reports.by-branch');
    Route::get('reports/by-employee', [\App\Http\Controllers\ReportController::class, 'reportsByEmployee'])->name('reports.by-employee');
    Route::get('reports/customer-purchases-collections', [\App\Http\Controllers\ReportController::class, 'customerPurchasesAndCollections'])->name('reports.customer-purchases-collections');
    Route::get('reports/customer-purchases-collections/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportCustomerPurchasesCollectionsPdf'])->name('reports.customer-purchases-collections.export-pdf');
    Route::get('reports/customer-purchases-collections/export-excel', [\App\Http\Controllers\ReportController::class, 'exportCustomerPurchasesCollectionsExcel'])->name('reports.customer-purchases-collections.export-excel');
    
    // Quotation Report routes
    Route::get('reports/quotations-by-category', [\App\Http\Controllers\QuotationReportController::class, 'index'])->name('reports.quotations-by-category');
    Route::get('reports/quotations-by-category/{categoryId}', [\App\Http\Controllers\QuotationReportController::class, 'showCategory'])->name('reports.quotations-by-category.detail');
    Route::get('reports/quotations-by-category/export-pdf', [\App\Http\Controllers\QuotationReportController::class, 'exportPdf'])->name('reports.quotations-by-category.export-pdf');
    Route::get('reports/quotations-by-category/export-excel', [\App\Http\Controllers\QuotationReportController::class, 'exportExcel'])->name('reports.quotations-by-category.export-excel');
    
    // Products by Category Report routes
    Route::get('reports/products-by-category', [\App\Http\Controllers\ProductsByCategoryController::class, 'index'])->name('reports.products-by-category');
    Route::get('reports/products-by-category/export-pdf', [\App\Http\Controllers\ProductsByCategoryController::class, 'exportPdf'])->name('reports.products-by-category.export-pdf');
Route::get('reports/products-by-category/export-excel', [\App\Http\Controllers\ProductsByCategoryController::class, 'exportExcel'])->name('reports.products-by-category.export-excel');

// تقارير جديدة
Route::get('reports/purchases', [\App\Http\Controllers\ReportController::class, 'purchasesReport'])->name('reports.purchases');
Route::get('reports/purchases/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportPurchasesPdf'])->name('reports.purchases.export-pdf');
Route::get('reports/purchases/export-excel', [\App\Http\Controllers\ReportController::class, 'exportPurchasesExcel'])->name('reports.purchases.export-excel');

Route::get('reports/customers', [\App\Http\Controllers\ReportController::class, 'customersReport'])->name('reports.customers');
Route::get('reports/customers/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportCustomersPdf'])->name('reports.customers.export-pdf');
Route::get('reports/customers/export-excel', [\App\Http\Controllers\ReportController::class, 'exportCustomersExcel'])->name('reports.customers.export-excel');

Route::get('reports/suppliers', [\App\Http\Controllers\ReportController::class, 'suppliersReport'])->name('reports.suppliers');
Route::get('reports/suppliers/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportSuppliersPdf'])->name('reports.suppliers.export-pdf');
Route::get('reports/suppliers/export-excel', [\App\Http\Controllers\ReportController::class, 'exportSuppliersExcel'])->name('reports.suppliers.export-excel');

Route::get('reports/expenses', [\App\Http\Controllers\ReportController::class, 'expensesReport'])->name('reports.expenses');
Route::get('reports/expenses/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportExpensesPdf'])->name('reports.expenses.export-pdf');
Route::get('reports/expenses/export-excel', [\App\Http\Controllers\ReportController::class, 'exportExpensesExcel'])->name('reports.expenses.export-excel');

Route::get('reports/returns', [\App\Http\Controllers\ReportController::class, 'returnsReport'])->name('reports.returns');
Route::get('reports/returns/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportReturnsPdf'])->name('reports.returns.export-pdf');
Route::get('reports/returns/export-excel', [\App\Http\Controllers\ReportController::class, 'exportReturnsExcel'])->name('reports.returns.export-excel');

Route::get('reports/invoices', [\App\Http\Controllers\ReportController::class, 'invoicesReport'])->name('reports.invoices');
Route::get('reports/invoices/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportInvoicesPdf'])->name('reports.invoices.export-pdf');
Route::get('reports/invoices/export-excel', [\App\Http\Controllers\ReportController::class, 'exportInvoicesExcel'])->name('reports.invoices.export-excel');

Route::get('reports/cash-flow', [\App\Http\Controllers\ReportController::class, 'cashFlowReport'])->name('reports.cash-flow');
Route::get('reports/cash-flow/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportCashFlowPdf'])->name('reports.cash-flow.export-pdf');
Route::get('reports/cash-flow/export-excel', [\App\Http\Controllers\ReportController::class, 'exportCashFlowExcel'])->name('reports.cash-flow.export-excel');

Route::get('reports/employees', [\App\Http\Controllers\ReportController::class, 'employeesReport'])->name('reports.employees');
Route::get('reports/employees/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportEmployeesPdf'])->name('reports.employees.export-pdf');
Route::get('reports/employees/export-excel', [\App\Http\Controllers\ReportController::class, 'exportEmployeesExcel'])->name('reports.employees.export-excel');


    // Smart Inventory & Sales Analysis Report
    Route::get('reports/smart-analysis', [\App\Http\Controllers\SmartAnalysisReportController::class, 'index'])->name('reports.smart-analysis');
    Route::get('reports/smart-analysis/export', [\App\Http\Controllers\SmartAnalysisReportController::class, 'export'])->name('reports.smart-analysis.export');
    
    Route::get('reports/comprehensive', [\App\Http\Controllers\ReportController::class, 'comprehensive'])->name('reports.comprehensive');
    Route::get('reports/comprehensive/export-excel', [\App\Http\Controllers\ReportController::class, 'exportComprehensiveExcel'])->name('reports.comprehensive.export-excel');

    Route::get('reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports');
    
    Route::resource('reports', \App\Http\Controllers\ReportController::class);
    Route::get('reports/unpaid-invoices', [\App\Http\Controllers\ReportController::class, 'unpaidInvoices'])->name('reports.unpaid-invoices');
    Route::get('reports/customer-debts', [\App\Http\Controllers\ReportController::class, 'customerDebts'])->name('reports.customer-debts');
    Route::get('reports/payments', [\App\Http\Controllers\ReportController::class, 'payments'])->name('reports.payments');

    // Expenses Module Routes
    Route::prefix('expenses')->name('expenses.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\ExpenseDashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', \App\Http\Controllers\ExpenseCategoryController::class);
        Route::resource('expenses', \App\Http\Controllers\ExpenseController::class);
        Route::get('reports', [\App\Http\Controllers\ExpenseReportController::class, 'index'])->name('reports');
        Route::get('reports/category', [\App\Http\Controllers\ExpenseReportController::class, 'categoryReport'])->name('reports.category');
        Route::get('reports/daily', [\App\Http\Controllers\ExpenseReportController::class, 'dailyReport'])->name('reports.daily');
        Route::get('reports/branch', [\App\Http\Controllers\ExpenseReportController::class, 'branchReport'])->name('reports.branch');
        Route::get('reports/export-pdf', [\App\Http\Controllers\ExpenseReportController::class, 'exportPdf'])->name('reports.export-pdf');
    });

    // HR Routes
    Route::prefix('hr')->name('hr.')->group(function () {
        Route::get('dashboard', [\App\Http\Controllers\HRDashboardController::class, 'index'])->name('dashboard');
        Route::get('employee-dashboard', [\App\Http\Controllers\HRDashboardController::class, 'employeeDashboard'])->name('employee-dashboard');

        // Attendance routes
        Route::post('attendance/check-in', [\App\Http\Controllers\AttendanceController::class, 'checkIn'])->name('attendance.check-in');
        Route::post('attendance/check-out', [\App\Http\Controllers\AttendanceController::class, 'checkOut'])->name('attendance.check-out');
        Route::get('attendance/monthly-report', [\App\Http\Controllers\AttendanceController::class, 'monthlyReport'])->name('attendance.monthly-report');
        Route::resource('attendance', \App\Http\Controllers\AttendanceController::class);

        // Salary routes
        Route::post('salaries/{salary}/add-component', [\App\Http\Controllers\SalaryController::class, 'addComponent'])->name('salaries.add-component');
        Route::delete('salaries/{salary}/remove-component/{component_id}', [\App\Http\Controllers\SalaryController::class, 'removeComponent'])->name('salaries.remove-component');
        Route::post('salaries/generate-payslips', [\App\Http\Controllers\SalaryController::class, 'generatePayslip'])->name('salaries.generate-payslips');
        Route::resource('salaries', \App\Http\Controllers\SalaryController::class);

        // Payslip routes
        Route::post('payslips/{payslip}/approve', [\App\Http\Controllers\PayslipController::class, 'approve'])->name('payslips.approve');
        Route::post('payslips/{payslip}/mark-paid', [\App\Http\Controllers\PayslipController::class, 'markAsPaid'])->name('payslips.mark-paid');
        Route::post('payslips/{payslip}/calculate-commission', [\App\Http\Controllers\PayslipController::class, 'calculateCommission'])->name('payslips.calculate-commission');
        Route::post('payslips/{payslip}/deduct-advances', [\App\Http\Controllers\PayslipController::class, 'deductAdvances'])->name('payslips.deduct-advances');
        Route::get('payslips/{payslip}/print', [\App\Http\Controllers\PayslipController::class, 'printPayslip'])->name('payslips.print');
        Route::get('payslips/{payslip}/export-pdf', [\App\Http\Controllers\PayslipController::class, 'exportPDF'])->name('payslips.export-pdf');
        Route::get('payslips/bulk/export', [\App\Http\Controllers\PayslipController::class, 'bulkExport'])->name('payslips.bulk-export');
        Route::resource('payslips', \App\Http\Controllers\PayslipController::class);

        // Advance routes
        Route::post('advances/{advance}/approve', [\App\Http\Controllers\AdvanceController::class, 'approve'])->name('advances.approve');
        Route::post('advances/{advance}/reject', [\App\Http\Controllers\AdvanceController::class, 'reject'])->name('advances.reject');
        Route::get('my-advances', [\App\Http\Controllers\AdvanceController::class, 'myAdvances'])->name('advances.my-advances');
        Route::post('request-advance', [\App\Http\Controllers\AdvanceController::class, 'requestAdvance'])->name('advances.request');
        Route::resource('advances', \App\Http\Controllers\AdvanceController::class);

        // Commission routes
        Route::post('commissions/calculate-month', [\App\Http\Controllers\CommissionController::class, 'calculateForMonth'])->name('commissions.calculate-month');
        Route::get('commissions/employee-report', [\App\Http\Controllers\CommissionController::class, 'employeeReport'])->name('commissions.employee-report');
        Route::resource('commissions', \App\Http\Controllers\CommissionController::class);

        // Employee account routes
        Route::get('accounts', [\App\Http\Controllers\EmployeeAccountController::class, 'index'])->name('accounts.index');
        Route::post('accounts/settle', [\App\Http\Controllers\EmployeeAccountController::class, 'settle'])->name('accounts.settle');
        Route::get('accounts/payment', [\App\Http\Controllers\EmployeeAccountController::class, 'payment'])->name('accounts.payment');
        Route::post('accounts/payment', [\App\Http\Controllers\EmployeeAccountController::class, 'storePayment'])->name('accounts.store-payment');
        Route::get('accounts/transactions', [\App\Http\Controllers\EmployeeAccountController::class, 'transactions'])->name('accounts.transactions');
        Route::get('accounts/print', [\App\Http\Controllers\EmployeeAccountController::class, 'print'])->name('accounts.print');

        // Performance routes
        Route::post('performances/generate-month', [\App\Http\Controllers\PerformanceController::class, 'generateForMonth'])->name('performances.generate-month');
        Route::get('performances/employee-report', [\App\Http\Controllers\PerformanceController::class, 'employeeReport'])->name('performances.employee-report');
        Route::get('performances/employee-stats/{employee}', [\App\Http\Controllers\PerformanceController::class, 'employeeStats'])->name('performances.employee-stats');
        Route::resource('performances', \App\Http\Controllers\PerformanceController::class);

        // Allowance routes
        Route::post('allowances/{allowance}/return', [\App\Http\Controllers\AllowanceController::class, 'returnItem'])->name('allowances.return');
        Route::post('allowances/{allowance}/missing', [\App\Http\Controllers\AllowanceController::class, 'markMissing'])->name('allowances.missing');
        Route::get('allowances/report', [\App\Http\Controllers\AllowanceController::class, 'activeAllowancesReport'])->name('allowances.report');
        Route::get('employee-allowances', [\App\Http\Controllers\AllowanceController::class, 'employeeAllowances'])->name('allowances.employee');
        Route::resource('allowances', \App\Http\Controllers\AllowanceController::class);

        // Document routes
        Route::get('documents/expiring', [\App\Http\Controllers\EmployeeDocumentController::class, 'expiringDocuments'])->name('documents.expiring');
        Route::get('documents/expired', [\App\Http\Controllers\EmployeeDocumentController::class, 'expiredDocuments'])->name('documents.expired');
        Route::get('my-documents', [\App\Http\Controllers\EmployeeDocumentController::class, 'employeeDocuments'])->name('documents.my-documents');
        Route::get('documents/{document}/download', [\App\Http\Controllers\EmployeeDocumentController::class, 'download'])->name('documents.download');
        Route::resource('documents', \App\Http\Controllers\EmployeeDocumentController::class);
    });

    // Settings routes
    Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');

    // Transport routes (summary)
    Route::prefix('transport')->name('transport.')->group(function () {
        Route::get('dashboard', [\App\Http\Controllers\TransportReportController::class, 'dashboard'])->name('dashboard');
        Route::resource('vehicles', \App\Http\Controllers\VehicleController::class);
        Route::resource('drivers', \App\Http\Controllers\DriverController::class);

        // Trip routes
        Route::get('trips/{trip}/calculate', [\App\Http\Controllers\TripController::class, 'calculate'])->name('trips.calculate');
        Route::post('trips/{trip}/complete', [\App\Http\Controllers\TripController::class, 'complete'])->name('trips.complete');
        Route::post('trips/{trip}/add-expense', [\App\Http\Controllers\TripController::class, 'addExpense'])->name('trips.add-expense');
        Route::post('trips/{trip}/add-fuel', [\App\Http\Controllers\TripController::class, 'addFuel'])->name('trips.add-fuel');
        Route::post('trips/{trip}/add-toll', [\App\Http\Controllers\TripController::class, 'addToll'])->name('trips.add-toll');
        Route::post('trips/{trip}/add-fine', [\App\Http\Controllers\TripController::class, 'addFine'])->name('trips.add-fine');
        
        // Driver Custody routes
        Route::post('trips/{trip}/custody', [\App\Http\Controllers\TripController::class, 'addCustody'])->name('trips.add-custody');
        Route::post('trips/{trip}/expense-from-custody', [\App\Http\Controllers\TripController::class, 'addExpenseFromCustody'])->name('trips.add-expense-from-custody');
        Route::post('trips/{trip}/settle-custody', [\App\Http\Controllers\TripController::class, 'settleCustody'])->name('trips.settle-custody');
        Route::get('trips/{trip}/custody-details', [\App\Http\Controllers\TripController::class, 'getCustodyDetails'])->name('trips.custody-details');
        
        // Trip Settlement routes (تسوية الرحلة)
        Route::post('trips/{trip}/settle', [\App\Http\Controllers\TripController::class, 'settleTrip'])->name('trips.settle');
        Route::get('trips/{trip}/preview-settlement', [\App\Http\Controllers\TripController::class, 'previewSettlement'])->name('trips.preview-settlement');
        
        Route::resource('trips', \App\Http\Controllers\TripController::class);
        
        // Driver Account routes
        Route::get('driver-accounts', [\App\Http\Controllers\DriverAccountController::class, 'index'])->name('driver-accounts.index');
        Route::get('driver-accounts/{driver}', [\App\Http\Controllers\DriverAccountController::class, 'show'])->name('driver-accounts.show');
        Route::get('driver-accounts/{driver}/receive', [\App\Http\Controllers\DriverAccountController::class, 'receiveShow'])->name('driver-accounts.receive');
        Route::post('driver-accounts/{driver}/receive', [\App\Http\Controllers\DriverAccountController::class, 'receive'])->name('driver-accounts.receive.store');
        Route::get('driver-accounts/{driver}/settlements', [\App\Http\Controllers\DriverAccountController::class, 'settlements'])->name('driver-accounts.settlements');
        Route::post('driver-accounts/{driver}/give-custody', [\App\Http\Controllers\DriverAccountController::class, 'giveCustody'])->name('driver-accounts.give-custody');
        Route::post('driver-accounts/{driver}/settle-custody', [\App\Http\Controllers\DriverAccountController::class, 'settleCustody'])->name('driver-accounts.settle-custody');
        Route::post('driver-accounts/{driver}/payment', [\App\Http\Controllers\DriverAccountController::class, 'payment'])->name('driver-accounts.payment');
        Route::get('driver-accounts/{driver}/print', [\App\Http\Controllers\DriverAccountController::class, 'print'])->name('driver-accounts.print');
        Route::get('driver-accounts/{driver}/balance', [\App\Http\Controllers\ExpenseController::class, 'balance'])->name('driver-accounts.balance');

        // Expense routes
        Route::get('expenses/fuel', [\App\Http\Controllers\TransportExpenseController::class, 'fuelIndex'])->name('expenses.fuel.index');
        Route::get('expenses/fuel/create', [\App\Http\Controllers\TransportExpenseController::class, 'fuelCreate'])->name('expenses.fuel.create');
        Route::post('expenses/fuel', [\App\Http\Controllers\TransportExpenseController::class, 'fuelStore'])->name('expenses.fuel.store');
        Route::delete('expenses/fuel/{fuelRecord}', [\App\Http\Controllers\TransportExpenseController::class, 'fuelDestroy'])->name('expenses.fuel.destroy');

        Route::get('expenses/tolls', [\App\Http\Controllers\TransportExpenseController::class, 'tollIndex'])->name('expenses.tolls.index');
        Route::get('expenses/tolls/create', [\App\Http\Controllers\TransportExpenseController::class, 'tollCreate'])->name('expenses.tolls.create');
        Route::post('expenses/tolls', [\App\Http\Controllers\TransportExpenseController::class, 'tollStore'])->name('expenses.tolls.store');
        Route::delete('expenses/tolls/{tollCard}', [\App\Http\Controllers\TransportExpenseController::class, 'tollDestroy'])->name('expenses.tolls.destroy');

        Route::get('expenses/fines', [\App\Http\Controllers\TransportExpenseController::class, 'fineIndex'])->name('expenses.fines.index');
        Route::get('expenses/fines/create', [\App\Http\Controllers\TransportExpenseController::class, 'fineCreate'])->name('expenses.fines.create');
        Route::get('expenses/fines/{fine}/pay', [\App\Http\Controllers\TransportExpenseController::class, 'finePayShow'])->name('expenses.fines.pay.show');
        Route::post('expenses/fines/{fine}/pay', [\App\Http\Controllers\TransportExpenseController::class, 'finePay'])->name('expenses.fines.pay');
        Route::delete('expenses/fines/{fine}', [\App\Http\Controllers\TransportExpenseController::class, 'fineDestroy'])->name('expenses.fines.destroy');

        Route::get('expenses/maintenance', [\App\Http\Controllers\TransportExpenseController::class, 'maintenanceIndex'])->name('expenses.maintenance.index');
        Route::get('expenses/maintenance/create', [\App\Http\Controllers\TransportExpenseController::class, 'maintenanceCreate'])->name('expenses.maintenance.create');
        Route::post('expenses/maintenance', [\App\Http\Controllers\TransportExpenseController::class, 'maintenanceStore'])->name('expenses.maintenance.store');
        Route::delete('expenses/maintenance/{maintenanceRecord}', [\App\Http\Controllers\TransportExpenseController::class, 'maintenanceDestroy'])->name('expenses.maintenance.destroy');

        // Reports
        Route::get('reports/vehicles', [\App\Http\Controllers\TransportReportController::class, 'vehiclesReport'])->name('reports.vehicles');
        Route::get('reports/drivers', [\App\Http\Controllers\TransportReportController::class, 'driversReport'])->name('reports.drivers');
        Route::get('reports/trips', [\App\Http\Controllers\TransportReportController::class, 'tripsReport'])->name('reports.trips');
        Route::get('reports/financial', [\App\Http\Controllers\TransportReportController::class, 'financialReport'])->name('reports.financial');
        Route::get('reports/fuel', [\App\Http\Controllers\TransportReportController::class, 'fuelReport'])->name('reports.fuel');
        Route::get('reports/maintenance', [\App\Http\Controllers\TransportReportController::class, 'maintenanceReport'])->name('reports.maintenance');
    });

    // Cafe routes (summary)
    Route::prefix('cafe')->name('cafe.')->group(function () {
        Route::get('/', [\App\Http\Controllers\CafeController::class, 'index'])->name('index');
        Route::get('/pos', [\App\Http\Controllers\CafePosController::class, 'index'])->name('pos');
        Route::post('/pos/order', [\App\Http\Controllers\CafePosController::class, 'createOrder'])->name('pos.create-order');
        Route::post('/pos/order/{orderId}/item', [\App\Http\Controllers\CafePosController::class, 'addItem'])->name('pos.add-item');
        Route::put('/pos/item/{itemId}', [\App\Http\Controllers\CafePosController::class, 'updateItem'])->name('pos.update-item');
        Route::delete('/pos/item/{itemId}', [\App\Http\Controllers\CafePosController::class, 'removeItem'])->name('pos.remove-item');
        Route::post('/pos/order/{orderId}/discount', [\App\Http\Controllers\CafePosController::class, 'applyDiscount'])->name('pos.apply-discount');
        Route::post('/pos/order/{orderId}/payment', [\App\Http\Controllers\CafePosController::class, 'processPayment'])->name('pos.payment');
        Route::get('/pos/order/{orderId}/print', [\App\Http\Controllers\CafePosController::class, 'printInvoice'])->name('pos.print');
        Route::post('/pos/order/{orderId}/cancel', [\App\Http\Controllers\CafePosController::class, 'cancelOrder'])->name('pos.cancel');
        
        // AJAX Routes
        Route::get('/products/category', [\App\Http\Controllers\CafePosController::class, 'getProductsByCategory'])->name('products.by-category');
        Route::get('/products/search', [\App\Http\Controllers\CafePosController::class, 'searchProducts'])->name('products.search');

        // Products Routes (Cafe-specific products)
        Route::get('/products', [\App\Http\Controllers\CafeProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [\App\Http\Controllers\CafeProductController::class, 'create'])->name('products.create');
        Route::post('/products', [\App\Http\Controllers\CafeProductController::class, 'store'])->name('products.store');
        Route::get('/products/{id}/edit', [\App\Http\Controllers\CafeProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{id}', [\App\Http\Controllers\CafeProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{id}', [\App\Http\Controllers\CafeProductController::class, 'destroy'])->name('products.destroy');
        Route::post('/products/quick-add', [\App\Http\Controllers\CafeProductController::class, 'quickAdd'])->name('products.quick-add');

        // Tables Routes
        Route::get('/tables', [\App\Http\Controllers\CafeTableController::class, 'index'])->name('tables');
        Route::post('/tables', [\App\Http\Controllers\CafeTableController::class, 'store'])->name('tables.store');
        Route::put('/tables/{id}', [\App\Http\Controllers\CafeTableController::class, 'update'])->name('tables.update');
        Route::delete('/tables/{id}', [\App\Http\Controllers\CafeTableController::class, 'destroy'])->name('tables.destroy');
        Route::post('/tables/status', [\App\Http\Controllers\CafeTableController::class, 'changeStatus'])->name('tables.status');
        Route::post('/tables/transfer', [\App\Http\Controllers\CafeTableController::class, 'transfer'])->name('tables.transfer');
        Route::post('/tables/merge', [\App\Http\Controllers\CafeTableController::class, 'merge'])->name('tables.merge');
        Route::get('/tables/{id}/orders', [\App\Http\Controllers\CafeTableController::class, 'getTableOrders'])->name('tables.orders');
        Route::get('/tables/{id}/print', [\App\Http\Controllers\CafeTableController::class, 'print'])->name('tables.print');
        Route::post('/tables/{orderId}/payment', [\App\Http\Controllers\CafeTableController::class, 'processTablePayment'])->name('tables.payment');
        Route::post('/tables/bulk-payment', [\App\Http\Controllers\CafeTableController::class, 'processBulkPayment'])->name('tables.bulk-payment');

        // Recipes Routes
        Route::get('/recipes', [\App\Http\Controllers\CafeRecipeController::class, 'index'])->name('recipes');
        Route::get('/recipes/{productId}', [\App\Http\Controllers\CafeRecipeController::class, 'show'])->name('recipes.show');
        Route::post('/recipes', [\App\Http\Controllers\CafeRecipeController::class, 'store'])->name('recipes.store');
        Route::put('/recipes/{id}', [\App\Http\Controllers\CafeRecipeController::class, 'update'])->name('recipes.update');
        Route::delete('/recipes/{id}', [\App\Http\Controllers\CafeRecipeController::class, 'destroy'])->name('recipes.destroy');
        Route::post('/recipes/{id}/toggle', [\App\Http\Controllers\CafeRecipeController::class, 'toggleActive'])->name('recipes.toggle');
        Route::get('/recipes/{productId}/cost', [\App\Http\Controllers\CafeRecipeController::class, 'getProductCost'])->name('recipes.cost');
        
        // Shifts Routes
        Route::get('/shifts', [\App\Http\Controllers\CafeShiftController::class, 'index'])->name('shifts');
        Route::get('/shifts/current', [\App\Http\Controllers\CafeShiftController::class, 'currentShift'])->name('shifts.current');
        Route::post('/shifts/open', [\App\Http\Controllers\CafeShiftController::class, 'openShift'])->name('shifts.open');
        Route::post('/shifts/close', [\App\Http\Controllers\CafeShiftController::class, 'closeShift'])->name('shifts.close');
        Route::post('/shifts/expense', [\App\Http\Controllers\CafeShiftController::class, 'addExpense'])->name('shifts.expense');
        Route::post('/shifts/return', [\App\Http\Controllers\CafeShiftController::class, 'addReturn'])->name('shifts.return');
        Route::get('/shifts/{id}', [\App\Http\Controllers\CafeShiftController::class, 'show'])->name('shifts.show');
        Route::get('/shifts/stats', [\App\Http\Controllers\CafeShiftController::class, 'getStats'])->name('shifts.stats');

        // Kitchen Routes
        Route::get('/kitchen', [\App\Http\Controllers\CafeKitchenController::class, 'index'])->name('kitchen');
        Route::post('/kitchen/item/{itemId}/status', [\App\Http\Controllers\CafeKitchenController::class, 'updateItemStatus'])->name('kitchen.item-status');
        Route::post('/kitchen/order/{orderId}/print/{printType}', [\App\Http\Controllers\CafeKitchenController::class, 'printToKitchen'])->name('kitchen.print');
        Route::post('/kitchen/item/{itemId}/print', [\App\Http\Controllers\CafeKitchenController::class, 'printItem'])->name('kitchen.print-item');
        Route::post('/kitchen/order/{orderId}/reprint', [\App\Http\Controllers\CafeKitchenController::class, 'reprint'])->name('kitchen.reprint');
        Route::get('/kitchen/logs', [\App\Http\Controllers\CafeKitchenController::class, 'logs'])->name('kitchen.logs');
        Route::get('/kitchen/kds', [\App\Http\Controllers\CafeKitchenController::class, 'kds'])->name('kitchen.kds');

        // Reports Routes
        Route::get('/reports', [\App\Http\Controllers\CafeReportController::class, 'index'])->name('reports');
        Route::get('/reports/sales-by-hour', [\App\Http\Controllers\CafeReportController::class, 'salesByHour'])->name('reports.sales-by-hour');
        Route::get('/reports/best-selling', [\App\Http\Controllers\CafeReportController::class, 'bestSelling'])->name('reports.best-selling');
        Route::get('/reports/consumption', [\App\Http\Controllers\CafeReportController::class, 'consumption'])->name('reports.consumption');
        Route::get('/reports/waste', [\App\Http\Controllers\CafeReportController::class, 'waste'])->name('reports.waste');
        Route::get('/reports/net-profit', [\App\Http\Controllers\CafeReportController::class, 'netProfit'])->name('reports.net-profit');
        Route::get('/reports/cashier-performance', [\App\Http\Controllers\CafeReportController::class, 'cashierPerformance'])->name('reports.cashier-performance');
        Route::get('/reports/tables-utilization', [\App\Http\Controllers\CafeReportController::class, 'tablesUtilization'])->name('reports.tables-utilization');
        Route::get('/reports/daily-summary', [\App\Http\Controllers\CafeReportController::class, 'dailySummary'])->name('reports.daily-summary');

        // Settings Routes
        Route::get('/settings', [\App\Http\Controllers\CafeController::class, 'settings'])->name('settings');
        Route::post('/settings', [\App\Http\Controllers\CafeController::class, 'updateSettings'])->name('settings.update');
        
        // Stats
        Route::get('/stats', [\App\Http\Controllers\CafeController::class, 'stats'])->name('stats');
    });
});

// Online Store Routes (Public)
Route::prefix('store/{shopSlug}')->name('online-store.')->group(function () {
    Route::get('/', [\App\Http\Controllers\OnlineStoreController::class, 'home'])->name('home');
    
    // Auth Routes for Store
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/category/{category}', [\App\Http\Controllers\OnlineStoreController::class, 'category'])->name('category');
    Route::get('/category/{category}/products-ajax', [\App\Http\Controllers\OnlineStoreController::class, 'categoryAjax'])->name('category.ajax');
    Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [\App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{cartItem}', [\App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear', [\App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
    Route::get('/checkout', [\App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout');
    Route::get('/categories', [\App\Http\Controllers\OnlineStoreController::class, 'categories'])->name('categories');
    Route::get('/product/{id}', [\App\Http\Controllers\OnlineStoreController::class, 'product'])->name('product');
    
    // ... other online store routes
});
