<nav id="sidebar" class="active">
    <div class="sidebar-header">
        <h3><i class="fas fa-cubes"></i> EdaraMS</h3>
        <strong>EMS</strong>
    </div>

    <ul class="list-unstyled components">
        {{-- الرئيسية --}}
        <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}">
                <i class="fas fa-home"></i>
                <span>الرئيسية</span>
            </a>
        </li>

        {{-- إدارة المبيعات --}}
        @can('view-sales')
        <li class="{{ request()->routeIs('sales.*') ? 'active' : '' }}">
            <a href="#salesSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('sales.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>إدارة المبيعات</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('sales.*') ? 'show' : '' }}" id="salesSubmenu">
                <li class="{{ request()->routeIs('sales.invoices.*') ? 'active' : '' }}">
                    <a href="#">فواتير البيع</a>
                </li>
                <li class="{{ request()->routeIs('sales-returns.*') ? 'active' : '' }}">
                    <a href="{{ route('sales-returns.index') }}">فواتير المرتجع</a>
                </li>
                <li><a href="#">عروض الأسعار</a></li>
                <li><a href="#">تقارير المبيعات</a></li>
            </ul>
        </li>
        @endcan

        {{-- إدارة المشتريات --}}
        @can('view-purchases')
        <li class="{{ request()->routeIs('purchases.*') ? 'active' : '' }}">
            <a href="#purchasesSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-shopping-cart"></i>
                <span>إدارة المشتريات</span>
            </a>
            <ul class="collapse list-unstyled" id="purchasesSubmenu">
                <li><a href="#">فواتير الشراء</a></li>
                <li><a href="#">مرتجعات الشراء</a></li>
                <li><a href="#">تقارير المشتريات</a></li>
            </ul>
        </li>
        @endcan

        {{-- العملاء --}}
        @can('view-customers')
        <li class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <a href="#customersSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-users"></i>
                <span>العملاء</span>
            </a>
            <ul class="collapse list-unstyled" id="customersSubmenu">
                <li><a href="#">قائمة العملاء</a></li>
                <li><a href="#">كشف حساب عميل</a></li>
                <li><a href="#">تقرير تحصيلات</a></li>
            </ul>
        </li>
        @endcan

        {{-- الموردين --}}
        @can('view-suppliers')
        <li class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
            <a href="#suppliersSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-truck-loading"></i>
                <span>الموردين</span>
            </a>
            <ul class="collapse list-unstyled" id="suppliersSubmenu">
                <li><a href="#">قائمة الموردين</a></li>
                <li><a href="#">الحسابات البنكية</a></li>
                <li><a href="#">خطابات الإيداع</a></li>
                <li><a href="#">كشف حساب مورد</a></li>
            </ul>
        </li>
        @endcan

        {{-- المنتجات والمخزون --}}
        @can('view-inventory')
        <li class="{{ request()->routeIs('inventory.*') || request()->routeIs('store.*') ? 'active' : '' }}">
            <a href="#inventorySubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-boxes"></i>
                <span>المنتجات والمخزون</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('inventory.*') || request()->routeIs('store.*') ? 'show' : '' }}" id="inventorySubmenu">
                <li><a href="#">المنتجات</a></li>
                {{-- مثال لرابط موجود في السياق --}}
                <li><a href="#">التصنيفات</a></li>
                <li><a href="#">المخزون</a></li>
                <li><a href="#">الجرد</a></li>
                <li><a href="#">حركة صنف</a></li>
            </ul>
        </li>
        @endcan

        {{-- إدارة السيارات والنقل --}}
        @can('view-transport')
        <li class="{{ request()->routeIs('transport.*') ? 'active' : '' }}">
            <a href="#transportSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-truck"></i>
                <span>إدارة السيارات</span>
            </a>
            <ul class="collapse list-unstyled" id="transportSubmenu">
                <li><a href="#">السيارات</a></li>
                <li><a href="#">السائقين</a></li>
                <li><a href="#">الرحلات</a></li>
                <li><a href="#">حساب السائق</a></li>
                <li><a href="#">عهدة السائق</a></li>
                <li><a href="#">مصروفات الطريق</a></li>
            </ul>
        </li>
        @endcan


            <a href="#hrSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('hr.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-user-tie"></i>
                <span>إدارة الموظفين</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('hr.*') ? 'show' : '' }}" id="hrSubmenu">
                <li><a href="#">قائمة الموظفين</a></li>
                <li><a href="{{ url('/hr/salaries') }}">الرواتب</a></li>
                <li><a href="{{ url('/hr/advances') }}">السلف</a></li>
                <li><a href="{{ url('/hr/attendance') }}">الحضور والانصراف</a></li>
                <li><a href="{{ url('/hr/allowances') }}">العهد</a></li>
            </ul>
        </li>
        @endcan

        {{-- المتجر الإلكتروني --}}
        @can('view-online-store')
        <li class="{{ request()->routeIs('online-store.*') ? 'active' : '' }}">
            <a href="#storeSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-globe"></i>
                <span>المتجر الإلكتروني</span>
            </a>
            <ul class="collapse list-unstyled" id="storeSubmenu">
                <li><a href="#">إعدادات المتجر</a></li>
                <li><a href="#">المنتجات المعروضة</a></li>
                <li><a href="#">الطلبات <span class="badge bg-danger float-end">جديد</span></a></li>
                <li><a href="#">العملاء أونلاين</a></li>
                <li><a href="#">بوابات الدفع</a></li>
            </ul>
        </li>
        @endcan

        {{-- إدارة الكافيه --}}
        @can('view-cafe')
        <li class="{{ request()->routeIs('cafe.*') ? 'active' : '' }}">
            <a href="#cafeSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('cafe.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-coffee"></i>
                <span>إدارة الكافيه</span>
            </a>
<ul class="collapse list-unstyled {{ request()->routeIs('cafe.*') ? 'show' : '' }}" id="cafeSubmenu">
                <li class="{{ request()->routeIs('cafe.pos') ? 'active' : '' }}">
                    <a href="{{ route('cafe.pos') }}">نقطة البيع (POS)</a>
                </li>
                <li class="{{ request()->routeIs('cafe.products*') ? 'active' : '' }}">
                    <a href="{{ route('cafe.products.index') }}">المنتجات</a>
                </li>
                <li class="{{ request()->routeIs('cafe.tables*') ? 'active' : '' }}">
                    <a href="{{ route('cafe.tables') }}">الطاولات</a>
                </li>
                <li class="{{ request()->routeIs('cafe.recipes*') ? 'active' : '' }}">
                    <a href="{{ route('cafe.recipes') }}">الوصفات</a>
                </li>
                <li class="{{ request()->routeIs('cafe.shifts*') ? 'active' : '' }}">
                    <a href="{{ route('cafe.shifts') }}">الشيفتات</a>
                </li>
                <li class="{{ request()->routeIs('cafe.kitchen*') ? 'active' : '' }}">
                    <a href="{{ route('cafe.kitchen') }}">طلبات المطبخ</a>
                </li>
                <li class="{{ request()->routeIs('cafe.reports*') ? 'active' : '' }}">
                    <a href="{{ route('cafe.reports') }}">تقارير الكافيه</a>
                </li>
                <li class="{{ request()->routeIs('cafe.settings') ? 'active' : '' }}">
                    <a href="{{ route('cafe.settings') }}">إعدادات الكافيه</a>
                </li>
            </ul>
        </li>
        @endcan

        {{-- الحسابات --}}
        @can('view-accounts')
        <li class="{{ request()->routeIs('accounts.*') ? 'active' : '' }}">
            <a href="#accountsSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-calculator"></i>
                <span>الحسابات</span>
            </a>
            <ul class="collapse list-unstyled" id="accountsSubmenu">
                <li><a href="#">الصندوق</a></li>
                <li><a href="#">البنك</a></li>
                <li><a href="#">سندات القبض</a></li>
                <li><a href="#">سندات الصرف</a></li>
                <li><a href="#">اليومية العامة</a></li>
                <li><a href="#">التقارير المالية</a></li>
            </ul>
        </li>
        @endcan

        {{-- الإعدادات --}}
        @can('view-settings')
        <li class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <a href="#settingsSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-cogs"></i>
                <span>الإعدادات</span>
            </a>
            <ul class="collapse list-unstyled" id="settingsSubmenu">
                <li><a href="#">بيانات الشركة</a></li>
                <li><a href="#">الفروع</a></li>
                <li><a href="#">المستخدمين</a></li>
                <li><a href="#">الصلاحيات</a></li>
                <li><a href="#">النسخ الاحتياطي</a></li>
            </ul>
        </li>
        @endcan
    </ul>

    <div class="sidebar-footer">
        <p class="text-center small text-muted mb-0">&copy; {{ date('Y') }} EdaraMS</p>
    </div>
</nav>