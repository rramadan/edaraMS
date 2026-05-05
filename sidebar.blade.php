<nav id="sidebar" class="active">
    <div class="sidebar-header">
        <h3><i class="fas fa-cubes"></i> EdaraMS</h3>
        <strong>EMS</strong>
    </div>

    <div class="sidebar-user-panel mt-3 pb-3 mb-3 d-flex align-items-center px-3 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
        <div class="image">
            <img src="{{ asset('img/avatar.png') }}" class="rounded-circle" alt="User Image" style="width: 35px; height: 35px; object-fit: cover;">
        </div>
        <div class="info ms-2">
            <a href="#" class="d-block text-white text-decoration-none" style="font-size: 0.9rem;">{{ auth()->user()->name ?? 'المستخدم' }}</a>
            <small class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->role ?? 'مسؤول النظام' }}</small>
        </div>
    </div>

    <ul class="list-unstyled components">
        <li class="px-3 mt-2 mb-1 text-muted small fw-bold text-uppercase">لوحة التحكم</li>
        <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}">
                <i class="fas fa-home"></i>
                <span>الرئيسية</span>
            </a>
        </li>

        <li class="px-3 mt-3 mb-1 text-muted small fw-bold text-uppercase">المبيعات والعملاء</li>
        <li class="{{ request()->routeIs('sales-invoices.*') || request()->routeIs('sales-returns.*') || request()->routeIs('customers.*') || request()->routeIs('reports.sales') ? 'active' : '' }}">
            <a href="#salesSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('sales-invoices.*') || request()->routeIs('sales-returns.*') || request()->routeIs('customers.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-cash-register"></i>
                <span>المبيعات والعملاء</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('sales-invoices.*') || request()->routeIs('sales-returns.*') || request()->routeIs('customers.*') || request()->routeIs('reports.sales') ? 'show' : '' }}" id="salesSubmenu">
                <li class="{{ request()->routeIs('sales-invoices.index') ? 'active' : '' }}">
                    <a href="{{ route('sales-invoices.index') }}"><i class="far fa-circle fa-xs me-2"></i> فواتير البيع</a>
                </li>
                <li class="{{ request()->routeIs('sales-returns.index') ? 'active' : '' }}">
                    <a href="{{ route('sales-returns.index') }}" class="text-warning"><i class="far fa-circle fa-xs me-2"></i> مرتجع المبيعات</a>
                </li>
                <li class="{{ request()->routeIs('customers.index') ? 'active' : '' }}">
                    <a href="{{ route('customers.index') }}"><i class="far fa-circle fa-xs me-2"></i> العملاء</a>
                </li>
                <li class="{{ request()->routeIs('reports.sales') ? 'active' : '' }}">
                    <a href="{{ route('reports.sales') }}"><i class="far fa-circle fa-xs me-2"></i> تقارير المبيعات</a>
                </li>
                <li class="{{ request()->routeIs('reports.customer-purchases-collections') ? 'active' : '' }}">
                    <a href="{{ route('reports.customer-purchases-collections') }}"><i class="far fa-circle fa-xs me-2"></i> كشف حساب عميل</a>
                </li>
            </ul>
        </li>

        <li class="px-3 mt-3 mb-1 text-muted small fw-bold text-uppercase">المشتريات والموردين</li>
        <li class="{{ request()->routeIs('invoices.*') || request()->routeIs('suppliers.*') ? 'active' : '' }}">
            <a href="#purchasesSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('invoices.*') || request()->routeIs('suppliers.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-shopping-cart"></i>
                <span>المشتريات والموردين</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('invoices.*') || request()->routeIs('suppliers.*') ? 'show' : '' }}" id="purchasesSubmenu">
                <li class="{{ request()->routeIs('invoices.index') ? 'active' : '' }}">
                    <a href="{{ route('invoices.index') }}"><i class="far fa-circle fa-xs me-2"></i> فواتير المشتريات</a>
                </li>
                <li class="{{ request()->routeIs('suppliers.index') ? 'active' : '' }}">
                    <a href="{{ route('suppliers.index') }}"><i class="far fa-circle fa-xs me-2"></i> الموردين</a>
                </li>
                <li class="{{ request()->routeIs('suppliers.letters') ? 'active' : '' }}">
                    <a href="{{ route('suppliers.letters') }}"><i class="far fa-circle fa-xs me-2"></i> خطابات البنوك</a>
                </li>
            </ul>
        </li>

        <li class="px-3 mt-3 mb-1 text-muted small fw-bold text-uppercase">إدارة المخزون</li>
        <li class="{{ request()->routeIs('inventories.*') || request()->routeIs('categories.*') ? 'active' : '' }}">
            <a href="#inventorySubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('inventories.*') || request()->routeIs('categories.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-boxes"></i>
                <span>المخزون</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('inventories.*') || request()->routeIs('categories.*') ? 'show' : '' }}" id="inventorySubmenu">
                <li class="{{ request()->routeIs('inventories.index') ? 'active' : '' }}">
                    <a href="{{ route('inventories.index') }}"><i class="far fa-circle fa-xs me-2"></i> المنتجات</a>
                </li>
                <li class="{{ request()->routeIs('categories.index') ? 'active' : '' }}">
                    <a href="{{ route('categories.index') }}"><i class="far fa-circle fa-xs me-2"></i> التصنيفات</a>
                </li>
                <li class="{{ request()->routeIs('reports.inventory') ? 'active' : '' }}">
                    <a href="{{ route('reports.inventory') }}"><i class="far fa-circle fa-xs me-2"></i> جرد المخزون</a>
                </li>
            </ul>
        </li>

        <li class="px-3 mt-3 mb-1 text-muted small fw-bold text-uppercase">إدارة النقل</li>
        <li class="{{ request()->routeIs('transport.*') ? 'active' : '' }}">
            <a href="#transportSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('transport.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-truck-moving"></i>
                <span>إدارة النقل</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('transport.*') ? 'show' : '' }}" id="transportSubmenu">
                <li class="{{ request()->routeIs('transport.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('transport.dashboard') }}"><i class="far fa-circle fa-xs me-2"></i> لوحة النقل</a>
                </li>
                <li class="{{ request()->routeIs('transport.trips.*') ? 'active' : '' }}">
                    <a href="{{ route('transport.trips.index') }}"><i class="far fa-circle fa-xs me-2"></i> الرحلات</a>
                </li>
                <li class="{{ request()->routeIs('transport.vehicles.*') ? 'active' : '' }}">
                    <a href="{{ route('transport.vehicles.index') }}"><i class="far fa-circle fa-xs me-2"></i> السيارات</a>
                </li>
                <li class="{{ request()->routeIs('transport.drivers.*') ? 'active' : '' }}">
                    <a href="{{ route('transport.drivers.index') }}"><i class="far fa-circle fa-xs me-2"></i> السائقين</a>
                </li>
                <li class="{{ request()->routeIs('transport.driver-accounts.*') ? 'active' : '' }}">
                    <a href="{{ route('transport.driver-accounts.index') }}"><i class="far fa-circle fa-xs me-2"></i> حسابات السائقين</a>
                </li>
                <li class="{{ request()->routeIs('transport.reports.fuel') ? 'active' : '' }}">
                    <a href="{{ route('transport.reports.fuel') }}"><i class="far fa-circle fa-xs me-2"></i> تقارير الوقود</a>
                </li>
            </ul>
        </li>

        <li class="px-3 mt-3 mb-1 text-muted small fw-bold text-uppercase">الموارد البشرية</li>
        <li class="{{ request()->routeIs('hr.*') || request()->routeIs('users.*') ? 'active' : '' }}">
            <a href="#hrSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('hr.*') || request()->routeIs('users.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-users-cog"></i>
                <span>الموارد البشرية</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('hr.*') || request()->routeIs('users.*') ? 'show' : '' }}" id="hrSubmenu">
                <li class="{{ request()->routeIs('hr.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('hr.dashboard') }}"><i class="far fa-circle fa-xs me-2"></i> لوحة HR</a>
                </li>
                <li class="{{ request()->routeIs('users.index') ? 'active' : '' }}">
                    <a href="{{ route('users.index') }}"><i class="far fa-circle fa-xs me-2"></i> الموظفين</a>
                </li>
                <li class="{{ request()->routeIs('hr.attendance.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.attendance.index') }}"><i class="far fa-circle fa-xs me-2"></i> الحضور والانصراف</a>
                </li>
                <li class="{{ request()->routeIs('hr.salaries.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.salaries.index') }}"><i class="far fa-circle fa-xs me-2"></i> هيكل الرواتب</a>
                </li>
                <li class="{{ request()->routeIs('hr.payslips.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.payslips.index') }}"><i class="far fa-circle fa-xs me-2"></i> مسيرات الرواتب</a>
                </li>
                <li class="{{ request()->routeIs('hr.advances.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.advances.index') }}"><i class="far fa-circle fa-xs me-2"></i> السلف</a>
                </li>
                <li class="{{ request()->routeIs('hr.allowances.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.allowances.index') }}"><i class="far fa-circle fa-xs me-2"></i> العهد</a>
                </li>
                <li class="{{ request()->routeIs('hr.commissions.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.commissions.index') }}"><i class="far fa-circle fa-xs me-2"></i> العمولات</a>
                </li>
                <li class="{{ request()->routeIs('hr.performances.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.performances.index') }}"><i class="far fa-circle fa-xs me-2"></i> التقييمات</a>
                </li>
                <li class="{{ request()->routeIs('hr.documents.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.documents.index') }}"><i class="far fa-circle fa-xs me-2"></i> الأرشيف والمستندات</a>
                </li>
            </ul>
        </li>

        <li class="px-3 mt-3 mb-1 text-muted small fw-bold text-uppercase">المتجر الإلكتروني</li>
        <li class="{{ request()->routeIs('online-store.*') ? 'active' : '' }}">
            <a href="#storeSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('online-store.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-store"></i>
                <span>المتجر الإلكتروني</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('online-store.*') ? 'show' : '' }}" id="storeSubmenu">
                <li class="{{ request()->routeIs('online-store.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('online-store.dashboard') }}"><i class="far fa-circle fa-xs me-2"></i> لوحة المتجر</a>
                </li>
                <li class="{{ request()->routeIs('online-store.settings') ? 'active' : '' }}">
                    <a href="{{ route('online-store.settings') }}"><i class="far fa-circle fa-xs me-2"></i> الإعدادات</a>
                </li>
            </ul>
        </li>

        <li class="px-3 mt-3 mb-1 text-muted small fw-bold text-uppercase">إدارة الكافيه</li>
        <li class="{{ request()->routeIs('cafe.*') ? 'active' : '' }}">
            <a href="#cafeSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('cafe.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-coffee"></i>
                <span>إدارة الكافيه</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('cafe.*') ? 'show' : '' }}" id="cafeSubmenu">
                <li class="{{ request()->routeIs('cafe.index') ? 'active' : '' }}">
                    <a href="{{ route('cafe.index') }}"><i class="far fa-circle fa-xs me-2"></i> لوحة الكافيه</a>
                </li>
                <li class="{{ request()->routeIs('cafe.pos') ? 'active' : '' }}">
                    <a href="{{ route('cafe.pos') }}"><i class="far fa-circle fa-xs me-2"></i> نقطة البيع (POS)</a>
                </li>
                <li class="{{ request()->routeIs('cafe.tables*') ? 'active' : '' }}">
                    <a href="{{ route('cafe.tables') }}"><i class="far fa-circle fa-xs me-2"></i> الطاولات</a>
                </li>
                <li class="{{ request()->routeIs('cafe.recipes*') ? 'active' : '' }}">
                    <a href="{{ route('cafe.recipes') }}"><i class="far fa-circle fa-xs me-2"></i> الوصفات</a>
                </li>
                <li class="{{ request()->routeIs('cafe.shifts*') ? 'active' : '' }}">
                    <a href="{{ route('cafe.shifts') }}"><i class="far fa-circle fa-xs me-2"></i> الشيفتات</a>
                </li>
                <li class="{{ request()->routeIs('cafe.kitchen*') ? 'active' : '' }}">
                    <a href="{{ route('cafe.kitchen') }}"><i class="far fa-circle fa-xs me-2"></i> طلبات المطبخ</a>
                </li>
                <li class="{{ request()->routeIs('cafe.reports*') ? 'active' : '' }}">
                    <a href="{{ route('cafe.reports') }}"><i class="far fa-circle fa-xs me-2"></i> التقارير</a>
                </li>
                <li class="{{ request()->routeIs('cafe.settings') ? 'active' : '' }}">
                    <a href="{{ route('cafe.settings') }}"><i class="far fa-circle fa-xs me-2"></i> الإعدادات</a>
                </li>
            </ul>
        </li>

        <li class="px-3 mt-3 mb-1 text-muted small fw-bold text-uppercase">إعدادات النظام</li>
        <li class="{{ request()->routeIs('roles.*') || request()->routeIs('branches.*') || request()->routeIs('shops.*') ? 'active' : '' }}">
            <a href="#settingsSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('roles.*') || request()->routeIs('branches.*') || request()->routeIs('shops.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-cog"></i>
                <span>إعدادات النظام</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('roles.*') || request()->routeIs('branches.*') || request()->routeIs('shops.*') ? 'show' : '' }}" id="settingsSubmenu">
                <li class="{{ request()->routeIs('shops.*') ? 'active' : '' }}">
                    <a href="{{ route('shops.index') }}"><i class="far fa-circle fa-xs me-2"></i> بيانات الشركة</a>
                </li>
                <li class="{{ request()->routeIs('branches.*') ? 'active' : '' }}">
                    <a href="{{ route('branches.index') }}"><i class="far fa-circle fa-xs me-2"></i> الفروع</a>
                </li>
                <li class="{{ request()->routeIs('roles.*') ? 'active' : '' }}">
                    <a href="{{ route('roles.index') }}"><i class="far fa-circle fa-xs me-2"></i> الصلاحيات</a>
                </li>
            </ul>
        </li>
        
        <li class="border-top mt-3 pt-3">
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-danger">
                <i class="fas fa-sign-out-alt"></i>
                <span>تسجيل الخروج</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>

    <div class="sidebar-footer">
        <p class="text-center small text-muted mb-0">&copy; {{ date('Y') }} EdaraMS v1.0</p>
    </div>
</nav>
