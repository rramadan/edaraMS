#!/bin/bash
# ملف الفحص والتثبيت - Categories Feature
# تاريخ الإنشاء: 15 فبراير 2026

echo "═══════════════════════════════════════════════════════"
echo "  فحص وتثبيت ميزة التصنيفات والمنتجات"
echo "═══════════════════════════════════════════════════════"
echo ""

# 1. التحقق من وجود الملفات الضرورية
echo "✓ فحص وجود الملفات الضرورية..."
echo ""

FILES_TO_CHECK=(
    "database/migrations/2026_02_15_add_image_and_description_to_categories_table.php"
    "app/Models/Category.php"
    "app/Http/Controllers/OnlineStoreController.php"
    "app/Http/Controllers/CategoryController.php"
    "resources/views/online-store/categories.blade.php"
    "resources/views/online-store/partials/products-grid.blade.php"
    "resources/views/online-store/home.blade.php"
    "routes/web.php"
    "database/seeders/CategorySeeder.php"
)

MISSING_FILES=()

for file in "${FILES_TO_CHECK[@]}"; do
    if [ -f "$file" ]; then
        echo "  ✅ $file"
    else
        echo "  ❌ $file - مفقود!"
        MISSING_FILES+=("$file")
    fi
done

echo ""

if [ ${#MISSING_FILES[@]} -eq 0 ]; then
    echo "✅ جميع الملفات موجودة!"
else
    echo "⚠️  الملفات المفقودة: ${#MISSING_FILES[@]}"
    for file in "${MISSING_FILES[@]}"; do
        echo "   - $file"
    done
fi

echo ""
echo "═══════════════════════════════════════════════════════"
echo "  الخطوات التالية المطلوبة"
echo "═══════════════════════════════════════════════════════"
echo ""

echo "1️⃣ تشغيل Migration:"
echo "   php artisan migrate"
echo ""

echo "2️⃣ إضافة بيانات تجريبية (اختياري):"
echo "   php artisan db:seed --class=CategorySeeder"
echo ""

echo "3️⃣ الوصول لصفحة الفئات:"
echo "   http://localhost/edaraMS/public/store/{shopSlug}/categories"
echo ""

echo "4️⃣ مسح الـ Cache (اختياري):"
echo "   php artisan cache:clear"
echo "   php artisan route:cache"
echo ""

echo "═══════════════════════════════════════════════════════"
echo "  معلومات الملفات المنشأة"
echo "═══════════════════════════════════════════════════════"
echo ""

echo "📁 ملفات المشروع الرئيسية:"
echo "   • resources/views/online-store/categories.blade.php"
echo "   • resources/views/online-store/partials/products-grid.blade.php"
echo "   • database/migrations/2026_02_15_add_image_and_description_to_categories_table.php"
echo "   • database/seeders/CategorySeeder.php"
echo ""

echo "📄 ملفات التوثيق:"
echo "   • CATEGORIES_DOCUMENTATION.md"
echo "   • CATEGORIES_USAGE_DEMO.php"
echo "   • CATEGORIES_QUICK_START.md"
echo "   • CATEGORIES_PROJECT_SUMMARY.md"
echo "   • SETUP_CATEGORIES_FEATURE.sh"
echo ""

echo "═══════════════════════════════════════════════════════"
echo "  اختبار سريع"
echo "═══════════════════════════════════════════════════════"
echo ""

echo "تشغيل فحوصات PHP..."
php -l app/Http/Controllers/OnlineStoreController.php > /dev/null 2>&1 && echo "  ✅ OnlineStoreController.php" || echo "  ❌ OnlineStoreController.php"
php -l app/Models/Category.php > /dev/null 2>&1 && echo "  ✅ Category.php" || echo "  ❌ Category.php"
php -l app/Http/Controllers/CategoryController.php > /dev/null 2>&1 && echo "  ✅ CategoryController.php" || echo "  ❌ CategoryController.php"

echo ""
echo "═══════════════════════════════════════════════════════"
echo "  ✨ الآن أنت جاهز للبدء!"
echo "═══════════════════════════════════════════════════════"
echo ""
echo "المزيد من المعلومات، راجع:"
echo "  • CATEGORIES_QUICK_START.md"
echo "  • CATEGORIES_DOCUMENTATION.md"
