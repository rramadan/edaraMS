<?php
$file = 'resources/views/dashboard.blade.php';
$content = file_get_contents($file);

$transportSection = '
        <!-- Transport (Broempt) Quick Links Section -->
        <div class="row mt-5 mb-4">
            <div class="col-12">
                <h4 style="color: #e91e63; border-bottom: 3px solid #e91e63; padding-bottom: 10px;">🚚 روابط سريعة - برومبت (إدارة النقل)</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-2 mb-3">
                <a href="{{ route(\'transport.dashboard\') }}" class="btn btn-outline-dark btn-block" style="width: 100%; padding: 15px; border-radius: 8px; border-color: #e91e63;">
                    <div style="font-size: 24px; margin-bottom: 5px;">🚛</div>
                    <div style="font-weight: bold; margin-bottom: 5px;">لوحة النقل</div>
                </a>
            </div>
            <div class="col-md-2 mb-3">
                <a href="{{ route(\'transport.vehicles.index\') }}" class="btn btn-outline-dark btn-block" style="width: 100%; padding: 15px; border-radius: 8px; border-color: #e91e63;">
                    <div style="font-size: 24px; margin-bottom: 5px;">🚗</div>
                    <div style="font-weight: bold; margin-bottom: 5px;">السيارات</div>
                </a>
            </div>
            <div class="col-md-2 mb-3">
                <a href="{{ route(\'transport.drivers.index\') }}" class="btn btn-outline-dark btn-block" style="width: 100%; padding: 15px; border-radius: 8px; border-color: #e91e63;">
                    <div style="font-size: 24px; margin-bottom: 5px;">👨‍✈️</div>
                    <div style="font-weight: bold; margin-bottom: 5px;">السائقين</div>
                </a>
            </div>
            <div class="col-md-2 mb-3">
                <a href="{{ route(\'transport.trips.index\') }}" class="btn btn-outline-dark btn-block" style="width: 100%; padding: 15px; border-radius: 8px; border-color: #e91e63;">
                    <div style="font-size: 24px; margin-bottom: 5px;">🛣️</div>
                    <div style="font-weight: bold; margin-bottom: 5px;">الرحلات</div>
                </a>
            </div>
            <div class="col-md-2 mb-3">
                <a href="{{ route(\'transport.expenses.fines.index\') }}" class="btn btn-outline-dark btn-block" style="width: 100%; padding: 15px; border-radius: 8px; border-color: #e91e63;">
                    <div style="font-size: 24px; margin-bottom: 5px;">⚠️</div>
                    <div style="font-weight: bold; margin-bottom: 5px;">الغرامات</div>
                </a>
            </div>
            <div class="col-md-2 mb-3">
                <a href="{{ route(\'transport.expenses.maintenance.index\') }}" class="btn btn-outline-dark btn-block" style="width: 100%; padding: 15px; border-radius: 8px; border-color: #e91e63;">
                    <div style="font-size: 24px; margin-bottom: 5px;">🔧</div>
                    <div style="font-weight: bold; margin-bottom: 5px;">الصيانة</div>
                </a>
            </div>
        </div>
    </div>
@endsection';

// Replace the end of the file
$content = preg_replace('/@endif\s*\n\s*<\/div>\s*\n@endsection/s', '@endif' . $transportSection, $content);

file_put_contents($file, $content);
echo "Done! Transport links added to dashboard.\n";
