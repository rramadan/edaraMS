<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use App\Helpers\ArabicHelper;
use Illuminate\Support\Collection;

class SmartAnalysisExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $rows = new Collection();

        // Title row with Arabic fix
        $rows->push([ArabicHelper::fixArabic('تقرير التحليل الذكي للمخزون والمبيعات - ' . date('Y-m-d H:i:s'))]);

        // Section headers with Arabic fix
        $sectionHeaders = [
            'منتجات مخزون منخفض',
            'المنتجات الأكثر مبيعًا',
            'المنتجات الراكدة',
            'اقتراحات إعادة الطلب',
            'تحليل الاتجاهات'
        ];

        // Section 1: Low Stock Products
        $rows->push(array_fill(0, 4, '') + [ArabicHelper::fixArabic('=== ' . $sectionHeaders[0] . ' ===')]);
        $lowStock = $this->data['lowStockProducts'] ?? collect();
        foreach ($lowStock as $product) {
            $rows->push([
                ArabicHelper::fixArabic($product->product_name ?? 'غير محدد'),
                $product->quantity ?? 0,
                $product->low_stock_alert ?? 0,
                number_format($product->avg_daily_sales ?? 0, 2),
                $product->suggested_qty ?? 0
            ]);
        }

        // Section 2: Top Selling Products
        $rows->push(array_fill(0, 4, '') + [ArabicHelper::fixArabic('=== ' . $sectionHeaders[1] . ' ===')]);
        $topSelling = $this->data['topSellingProducts'] ?? collect();
        foreach ($topSelling as $item) {
            $rows->push([
                ArabicHelper::fixArabic($item->product_name ?? 'غير محدد'),
                $item->total_quantity ?? 0,
                $item->sales_count ?? 0,
                number_format($item->total_revenue ?? 0, 2),
                ''
            ]);
        }

        // Section 3: Slow Moving Products
        $rows->push(array_fill(0, 4, '') + [ArabicHelper::fixArabic('=== ' . $sectionHeaders[2] . ' ===')]);
        $slowMoving = $this->data['slowMovingProducts'] ?? collect();
        foreach ($slowMoving as $item) {
            $rows->push([
                ArabicHelper::fixArabic($item->product?->product_name ?? 'غير محدد'),
                $item->last_sale_date ?? 'غير محدد',
                $item->current_qty ?? 0,
                $item->days_since_last_sale ?? 'غير محدد',
                ''
            ]);
        }

        // Section 4: Reorder Suggestions
        $rows->push(array_fill(0, 4, '') + [ArabicHelper::fixArabic('=== ' . $sectionHeaders[3] . ' ===')]);
        $reorder = $this->data['reorderSuggestions'] ?? collect();
        foreach ($reorder as $product) {
            $rows->push([
                ArabicHelper::fixArabic($product->product_name ?? 'غير محدد'),
                $product->quantity ?? 0,
                '',
                '',
                $product->suggested_qty ?? 0
            ]);
        }

        // Section 5: Trends Analysis
        $rows->push(array_fill(0, 4, '') + [ArabicHelper::fixArabic('=== ' . $sectionHeaders[4] . ' ===')]);
        $trends = $this->data['trendsAnalysis'] ?? [];
        foreach ($trends as $trend) {
            $rows->push([
                ArabicHelper::fixArabic($trend['product_name'] ?? 'غير محدد'),
                $trend['qty_period1'] ?? 0,
                $trend['qty_period2'] ?? 0,
                $trend['trend'] ?? 'غير محدد',
                number_format($trend['diff'] ?? 0, 2)
            ]);
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'المعلومات',
            'القيمة 1',
            'القيمة 2', 
            'القيمة 3',
            'القيمة 4 / القيمة 5'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Title styling
        $sheet->getStyle('A1:E1')->getFont()->setBold(true)->setSize(16)->setName('Arial Unicode MS');
        $sheet->getStyle('A1:E1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        // Get dimensions for font application and header detection
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        
        // Apply Arabic font to entire used range (PhpSpreadsheet 2.x compatible)
        $sheet->getStyle('A1:' . $highestColumn . $highestRow)->getFont()->setName('Arial Unicode MS');
        
        // Auto-detect section header rows and style them (check column A where === headers appear)
        for ($row = 2; $row <= $highestRow; $row++) {
            $cellValue = $sheet->getCell('A' . $row)->getValue();
            if (is_string($cellValue) && strpos($cellValue, '===') !== false) {
                $sheet->getStyle('A' . $row . ':' . $highestColumn . $row)->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A' . $row . ':' . $highestColumn . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                $sheet->getStyle('A' . $row . ':' . $highestColumn . $row)->getFill()->getStartColor()->setARGB('3498DB');
                $sheet->getStyle('A' . $row . ':' . $highestColumn . $row)->getFont()->getColor()->setARGB('FFFFFF');
                $sheet->getStyle('A' . $row . ':' . $highestColumn . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }
        }
        
        // Right align numeric columns (B-E)
        foreach (range('B', 'E') as $col) {
            $sheet->getStyle($col . '1:' . $col . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }
        
        // Arabic/RTL support
        $sheet->setRightToLeft(true);
        
        return [];
    }

    public function title(): string
    {
        return 'تقرير التحليل الذكي';
    }
}

