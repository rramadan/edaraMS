<?php

namespace App\Services;

use Mpdf\Mpdf;
use Exception;

class PdfExportService
{
    /**
     * Generate PDF from HTML content with Arabic support
     * 
     * @param string $htmlContent
     * @param string $filename
     * @param array $options
     * @return \Mpdf\Mpdf
     */
    public function generatePdf($htmlContent, $filename = 'report.pdf', $options = [])
    {
        $defaultOptions = [
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'L', // Landscape
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 15,
            'margin_bottom' => 15,
            'margin_header' => 5,
            'margin_footer' => 5,
            'tempDir' => storage_path('framework/cache/mpdf'),
            'default_font' => 'Courier New',
            'default_font_size' => 12,
            'autoLangToFont' => true,
            'useArabicScript' => true,
            'useSubstitutions' => true,
        ];

        $mpdfOptions = array_merge($defaultOptions, $options);

        try {
            // Create MPDF instance with merged options
            $mpdf = new Mpdf($mpdfOptions);

            // Set default font for Arabic support
            $mpdf->setDefaultFont('Courier New');

            // Set document properties
            $mpdf->SetTitle('تقرير التحليل الذكي');
            $mpdf->SetAuthor(config('app.name'));
            $mpdf->SetCreator(config('app.name'));

            // Add metadata for RTL support
            $mpdf->SetLanguage('ar');

            // Load HTML content
            $mpdf->WriteHTML($htmlContent, 2);

            return $mpdf;
        } catch (Exception $e) {
            throw new Exception('خطأ في إنشاء ملف PDF: ' . $e->getMessage());
        }
    }

    /**
     * Generate and download PDF
     * 
     * @param string $htmlContent
     * @param string $filename
     * @param array $options
     * @return \Illuminate\Http\Response
     */
    public function downloadPdf($htmlContent, $filename = 'report.pdf', $options = [])
    {
        try {
            $mpdf = $this->generatePdf($htmlContent, $filename, $options);

            // Output PDF as download
            return $mpdf->Output($filename, 'D');
        } catch (Exception $e) {
            throw $e;
        }
    }

    /**
     * Generate and save PDF to storage
     * 
     * @param string $htmlContent
     * @param string $filename
     * @param string $path
     * @param array $options
     * @return string
     */
    public function savePdf($htmlContent, $filename = 'report.pdf', $path = 'pdfs', $options = [])
    {
        try {
            $mpdf = $this->generatePdf($htmlContent, $filename, $options);

            $fullPath = storage_path("app/{$path}");
            if (!file_exists($fullPath)) {
                mkdir($fullPath, 0755, true);
            }

            $filePath = "{$fullPath}/{$filename}";
            $mpdf->Output($filePath, 'F');

            return $filePath;
        } catch (Exception $e) {
            throw $e;
        }
    }

    /**
     * Get HTML content from Blade view
     * 
     * @param string $view
     * @param array $data
     * @return string
     */
    public function getHtmlFromView($view, $data = [])
    {
        return view($view, $data)->render();
    }

    /**
     * Generate PDF from Blade view and download
     * 
     * @param string $view
     * @param array $data
     * @param string $filename
     * @param array $options
     * @return \Illuminate\Http\Response
     */
    public function viewToPdfDownload($view, $data = [], $filename = 'report.pdf', $options = [])
    {
        $htmlContent = $this->getHtmlFromView($view, $data);
        return $this->downloadPdf($htmlContent, $filename, $options);
    }

    /**
     * Generate PDF from Blade view and save
     * 
     * @param string $view
     * @param array $data
     * @param string $filename
     * @param string $path
     * @param array $options
     * @return string
     */
    public function viewToPdfSave($view, $data = [], $filename = 'report.pdf', $path = 'pdfs', $options = [])
    {
        $htmlContent = $this->getHtmlFromView($view, $data);
        return $this->savePdf($htmlContent, $filename, $path, $options);
    }

    /**
     * Create temporary directory for MPDF cache if it doesn't exist
     */
    public static function ensureTempDirectory()
    {
        $tempDir = storage_path('framework/cache/mpdf');
        if (!file_exists($tempDir)) {
            @mkdir($tempDir, 0755, true);
        }
    }
}
