@echo off
REM ملف الفحص والتثبيت - Categories Feature (Windows)
REM تاريخ الإنشاء: 15 فبراير 2026

echo.
echo ===============================================================
echo   فحص وتثبيت ميزة التصنيفات والمنتجات
echo ===============================================================
echo.

echo ^✓ فحص وجود الملفات الضرورية...
echo.

REM فحص الملفات
set "MISSING=0"

if exist "database\migrations\2026_02_15_add_image_and_description_to_categories_table.php" (
    echo   [OK] database\migrations\2026_02_15_add_image_and_description_to_categories_table.php
) else (
    echo   [MISSING] database\migrations\2026_02_15_add_image_and_description_to_categories_table.php
    set "MISSING=1"
)

if exist "app\Models\Category.php" (
    echo   [OK] app\Models\Category.php
) else (
    echo   [MISSING] app\Models\Category.php
    set "MISSING=1"
)

if exist "app\Http\Controllers\OnlineStoreController.php" (
    echo   [OK] app\Http\Controllers\OnlineStoreController.php
) else (
    echo   [MISSING] app\Http\Controllers\OnlineStoreController.php
    set "MISSING=1"
)

if exist "resources\views\online-store\categories.blade.php" (
    echo   [OK] resources\views\online-store\categories.blade.php
) else (
    echo   [MISSING] resources\views\online-store\categories.blade.php
    set "MISSING=1"
)

if exist "resources\views\online-store\partials\products-grid.blade.php" (
    echo   [OK] resources\views\online-store\partials\products-grid.blade.php
) else (
    echo   [MISSING] resources\views\online-store\partials\products-grid.blade.php
    set "MISSING=1"
)

echo.

if %MISSING% equ 0 (
    echo [SUCCESS] جميع الملفات موجودة!
) else (
    echo [WARNING] بعض الملفات مفقودة!
    pause
)

echo.
echo ===============================================================
echo   الخطوات التالية المطلوبة
echo ===============================================================
echo.

echo 1 - تشغيل Migration:
echo    php artisan migrate
echo.

echo 2 - إضافة بيانات تجريبية (اختياري):
echo    php artisan db:seed --class=CategorySeeder
echo.

echo 3 - الوصول لصفحة الفئات:
echo    http://localhost/edaraMS/public/store/{shopSlug}/categories
echo.

echo 4 - مسح الـ Cache (اختياري):
echo    php artisan cache:clear
echo    php artisan route:cache
echo.

echo ===============================================================
echo   ملفات التوثيق
echo ===============================================================
echo.

echo   • CATEGORIES_DOCUMENTATION.md
echo   • CATEGORIES_USAGE_DEMO.php
echo   • CATEGORIES_QUICK_START.md
echo   • CATEGORIES_PROJECT_SUMMARY.md
echo.

echo ===============================================================
echo   اختبار سريع
echo ===============================================================
echo.

echo تشغيل فحوصات PHP...
php -l app\Http\Controllers\OnlineStoreController.php > nul 2>&1 && (
    echo   [OK] OnlineStoreController.php
) || (
    echo   [ERROR] OnlineStoreController.php
)

php -l app\Models\Category.php > nul 2>&1 && (
    echo   [OK] Category.php
) || (
    echo   [ERROR] Category.php
)

php -l app\Http\Controllers\CategoryController.php > nul 2>&1 && (
    echo   [OK] CategoryController.php
) || (
    echo   [ERROR] CategoryController.php
)

echo.
echo ===============================================================
echo   [SUCCESS] انت جاهز للبدء!
echo ===============================================================
echo.

echo للمزيد من المعلومات, راجع:
echo   • CATEGORIES_QUICK_START.md
echo   • CATEGORIES_DOCUMENTATION.md
echo.

pause
