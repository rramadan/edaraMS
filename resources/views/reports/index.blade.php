@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">التقارير</h1>

    <div class="row">

        <div class="col-md-12 mb-4">
            <div class="card border-success shadow-lg">
                <div class="card-body text-center">
                    <h4 class="card-title text-success mb-3">
                        <i class="fas fa-brain me-2"></i>تقرير التحليل الذكي (Smart Analysis)
                    </h4>
                    <p class="card-text lead">تحليل ذكي للمخزون والمبيعات: المنتجات الناقصة، اقتراحات الشراء، المنتجات الراكدة، الاتجاهات، وأكثر</p>
                    <a href="{{ route('reports.smart-analysis') }}" class="btn btn-success btn-lg">
                        <i class="fas fa-eye me-2"></i>عرض تقرير التحليل الذكي
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-4">
            <div class="card border-primary shadow-lg">
                <div class="card-body text-center">
                    <h4 class="card-title text-primary mb-3">
                        <i class="fas fa-chart-dashboard me-2"></i>التقرير الشامل
                    </h4>
                    <p class="card-text lead">تجميع كل التقارير في لوحة واحدة مع فلترة بالفترة وتصدير Excel</p>
                    <a href="{{ route('reports.comprehensive') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-eye me-2"></i>عرض التقرير الشامل
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">تقرير المبيعات</h5>
                    <p class="card-text">عرض تقارير المبيعات التفصيلية</p>
                    <a href="{{ route('reports.sales') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">الأرباح والخسائر</h5>
                    <p class="card-text">تقرير الأرباح والخسائر</p>
                    <a href="{{ route('reports.profits-losses') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">تقرير المخزون</h5>
                    <p class="card-text">عرض حالة المخزون</p>
                    <a href="{{ route('reports.inventory') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">المنتجات الأكثر مبيعاً</h5>
                    <p class="card-text">قائمة المنتجات الأكثر مبيعاً</p>
                    <a href="{{ route('reports.best-selling') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">التقارير حسب الفرع</h5>
                    <p class="card-text">تقارير المبيعات لكل فرع</p>
                    <a href="{{ route('reports.by-branch') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">التقارير حسب الموظف</h5>
                    <p class="card-text">تقارير المبيعات لكل موظف</p>
                    <a href="{{ route('reports.by-employee') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">مشتريات وتحصيلات العملاء</h5>
                    <p class="card-text">تقرير شامل لمشتريات وتحصيلات العملاء</p>
                    <a href="{{ route('reports.customer-purchases-collections') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <!--<div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">عروض الأسعار حسب التصنيفات</h5>
                    <p class="card-text">تقرير عروض الأسعار مجمعة حسب تصنيفات المنتجات</p>
                    <a href="{{ route('reports.quotations-by-category') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>-->

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">المنتجات حسب التصنيف</h5>
                    <p class="card-text">عرض المنتجات المفلترة حسب التصنيف المحدد</p>
                    <a href="{{ route('reports.products-by-category') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

<div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">تقرير قرب انتهاء الصلاحية</h5>
                    <p class="card-text">عرض المنتجات التي اقتربت من انتهاء الصلاحية في فترة محددة</p>
                    <a href="{{ route('reports.expiry') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">تقرير المشتريات</h5>
                    <p class="card-text">إجمالي المشتريات، عدد أوامر الشراء، الموردين الأكثر تعاملاً</p>
                    <a href="{{ route('reports.purchases') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">تقرير العملاء</h5>
                    <p class="card-text">أفضل العملاء، العملاء غير النشطين، مديونية العملاء</p>
                    <a href="{{ route('reports.customers') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">تقرير الموردين</h5>
                    <p class="card-text">إجمالي التعاملات، الموردين الأكثر توريداً، المديونية</p>
                    <a href="{{ route('reports.suppliers') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">تقرير المصروفات</h5>
                    <p class="card-text">المصروفات حسب النوع والفترة الزمنية</p>
                    <a href="{{ route('reports.expenses') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">تقرير المرتجعات</h5>
                    <p class="card-text">عدد وقيمة المرتجعات حسب التاريخ والعميل</p>
                    <a href="{{ route('reports.returns') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">تقرير الفواتير</h5>
                    <p class="card-text">الفواتير المدفوعة/غير المدفوعة/المتأخرة</p>
                    <a href="{{ route('reports.invoices') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">تقرير حركة الصندوق</h5>
                    <p class="card-text">عمليات القبض والصرف والرصيد الحالي</p>
                    <a href="{{ route('reports.cash-flow') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>

        <!--<div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">تقرير الموظفين</h5>
                    <p class="card-text">الرواتب، الحضور، السلف والخصومات</p>
                    <a href="{{ route('reports.employees') }}" class="btn btn-primary">عرض التقرير</a>
                </div>
            </div>
        </div>-->
    </div>
</div>
@endsection
