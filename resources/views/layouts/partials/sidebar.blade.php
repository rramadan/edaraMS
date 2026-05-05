@php
    $user = auth()->user();
@endphp

<nav id="sidebar">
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

        {{-- المبيعات والعملاء --}}
        <li class="{{ request()->routeIs('sales-invoices.*') || request()->routeIs('sales-returns.*') || request()->routeIs('customers.*') || request()->routeIs('reports.sales') ? 'active' : '' }}">
            <a href="#salesSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('sales-invoices.*') || request()->routeIs('sales-returns.*') || request()->routeIs('customers.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-cash-register"></i>
                <span>المبيعات والعملاء</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('sales-invoices.*') || request()->routeIs('sales-returns.*') || request()->routeIs('customers.*') || request()->routeIs('reports.sales') ? 'show' : '' }}" id="salesSubmenu">
                <li class="{{ request()->routeIs('sales-invoices.index') ? 'active' : '' }}">
                    <a href="{{ route('sales-invoices.index') }}">فواتير البيع</a>
                </li>
                <li class="{{ request()->routeIs('sales-returns.index') ? 'active' : '' }}">
                    <a href="{{ route('sales-returns.index') }}">مرتجع المبيعات</a>
                </li>
                <li class="{{ request()->routeIs('customers.index') ? 'active' : '' }}">
                    <a href="{{ route('customers.index') }}">العملاء</a>
                </li>
                @if($user->hasPermissionTo('reports'))
                <li class="{{ request()->routeIs('reports.sales') ? 'active' : '' }}">
                    <a href="{{ route('reports.sales') }}">تقارير المبيعات</a>
                </li>
                <li class="{{ request()->routeIs('reports.customer-purchases-collections') ? 'active' : '' }}">
                    <a href="{{ route('reports.customer-purchases-collections') }}">كشف حساب عميل</a>
                </li>
                @endif
            </ul>
        </li>

        {{-- المشتريات والموردين --}}
        <li class="{{ request()->routeIs('invoices.*') || request()->routeIs('suppliers.*') ? 'active' : '' }}">
            <a href="#purchasesSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('invoices.*') || request()->routeIs('suppliers.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-shopping-cart"></i>
                <span>المشتريات والموردين</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('invoices.*') || request()->routeIs('suppliers.*') ? 'show' : '' }}" id="purchasesSubmenu">
                <li class="{{ request()->routeIs('invoices.index') ? 'active' : '' }}">
                    <a href="{{ route('invoices.index') }}">فواتير المشتريات</a>
                </li>
                @if($user->is_owner)
                <li class="{{ request()->routeIs('suppliers.index') ? 'active' : '' }}">
                    <a href="{{ route('suppliers.index') }}">الموردين</a>
                </li>
                <li class="{{ request()->routeIs('suppliers.letters') ? 'active' : '' }}">
                    <a href="{{ route('suppliers.letters') }}">خطابات البنوك</a>
                </li>
                @endif
            </ul>
        </li>

        {{-- المخزون --}}
        <li class="{{ request()->routeIs('inventories.*') || request()->routeIs('categories.*') ? 'active' : '' }}">
            <a href="#inventorySubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('inventories.*') || request()->routeIs('categories.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-boxes"></i>
                <span>المخزون</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('inventories.*') || request()->routeIs('categories.*') ? 'show' : '' }}" id="inventorySubmenu">
                <li class="{{ request()->routeIs('inventories.index') ? 'active' : '' }}">
                    <a href="{{ route('inventories.index') }}">المنتجات</a>
                </li>
                <li class="{{ request()->routeIs('categories.index') ? 'active' : '' }}">
                    <a href="{{ route('categories.index') }}">التصنيفات</a>
                </li>
                @if($user->hasPermissionTo('reports'))
                <li class="{{ request()->routeIs('reports.inventory') ? 'active' : '' }}">
                    <a href="{{ route('reports.inventory') }}">جرد المخزون</a>
                </li>
                @endif
            </ul>
        </li>

        {{-- النقل (برومبت) --}}
        <li class="{{ request()->routeIs('transport.*') ? 'active' : '' }}">
            <a href="#transportSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('transport.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-truck-moving"></i>
                <span>إدارة النقل</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('transport.*') ? 'show' : '' }}" id="transportSubmenu">
                <li class="{{ request()->routeIs('transport.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('transport.dashboard') }}">لوحة النقل</a>
                </li>
                <li class="{{ request()->routeIs('transport.trips.*') ? 'active' : '' }}">
                    <a href="{{ route('transport.trips.index') }}">الرحلات</a>
                </li>
                <li class="{{ request()->routeIs('transport.vehicles.*') ? 'active' : '' }}">
                    <a href="{{ route('transport.vehicles.index') }}">السيارات</a>
                </li>
                <li class="{{ request()->routeIs('transport.drivers.*') ? 'active' : '' }}">
                    <a href="{{ route('transport.drivers.index') }}">السائقين</a>
                </li>
                <li class="{{ request()->routeIs('transport.driver-accounts.*') ? 'active' : '' }}">
                    <a href="{{ route('transport.driver-accounts.index') }}">حسابات السائقين</a>
                </li>
                <li class="{{ request()->routeIs('transport.reports.fuel') ? 'active' : '' }}">
                    <a href="{{ route('transport.reports.fuel') }}">تقارير الوقود</a>
                </li>
            </ul>
        </li>

        {{-- الموارد البشرية --}}
        @if($user->canViewHR() || $user->canManageHR() || $user->hasPermissionTo('manage_users'))
<li class="{{ request()->routeIs('hr.*') || request()->routeIs('users.*') ? 'active' : '' }}">
            <a href="#hrSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('hr.*') || request()->routeIs('users.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-users-cog"></i>
                <span>الموارد البشرية</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('hr.*') || request()->routeIs('users.*') ? 'show' : '' }}" id="hrSubmenu">
                @if($user->canViewHR() || $user->canManageHR())
                <li class="{{ request()->routeIs('hr.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('hr.dashboard') }}">لوحة HR</a>
                </li>
                @endif
                @if($user->hasPermissionTo('manage_users'))
                <li class="{{ request()->routeIs('users.index') ? 'active' : '' }}">
                    <a href="{{ route('users.index') }}">الموظفين</a>
                </li>
                @endif
                @if($user->canViewHR() || $user->canManageHR())
                <li class="{{ request()->routeIs('hr.attendance.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.attendance.index') }}">الحضور والانصراف</a>
                </li>
                <li class="{{ request()->routeIs('hr.salaries.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.salaries.index') }}">هيكل الرواتب</a>
                </li>
                <li class="{{ request()->routeIs('hr.payslips.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.payslips.index') }}">مسيرات الرواتب</a>
                </li>
                <li class="{{ request()->routeIs('hr.advances.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.advances.index') }}">السلف</a>
                </li>
                <li class="{{ request()->routeIs('hr.allowances.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.allowances.index') }}">العهد</a>
                </li>
                <li class="{{ request()->routeIs('hr.commissions.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.commissions.index') }}">العمولات</a>
                </li>

                <li class="{{ request()->routeIs('hr.performances.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.performances.index') }}">التقييمات</a>
                </li>
                <li class="{{ request()->routeIs('hr.documents.*') ? 'active' : '' }}">
                    <a href="{{ route('hr.documents.index') }}">الأرشيف والمستندات</a>
                </li>
                @endif
            </ul>
        </li>
        @endif

        {{-- إدارة المصروفات --}}
        <li class="{{ request()->routeIs('expenses.*') ? 'active' : '' }}">
            <a href="#expensesSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('expenses.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-receipt"></i>
                <span>إدارة المصروفات</span>
            </a>
<ul class="collapse list-unstyled {{ request()->routeIs('expenses.*') ? 'show' : '' }}" id="expensesSubmenu">
                <li class="{{ request()->routeIs('expenses.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('expenses.dashboard') }}">لوحة المصروفات</a>
                </li>
                <li class="{{ request()->routeIs('expenses.expenses.*') ? 'active' : '' }}">

                    <a href="{{ route('expenses.expenses.index') }}">المصروفات</a>
                </li>
                <li class="{{ request()->routeIs('expenses.categories.*') ? 'active' : '' }}">
                    <a href="{{ route('expenses.categories.index') }}">أنواع المصروفات</a>
                </li>
                <li class="{{ request()->routeIs('expenses.reports.*') ? 'active' : '' }}">
                    <a href="{{ route('expenses.reports') }}">تقارير المصروفات</a>
                </li>
            </ul>
        </li>

        {{-- المتجر الإلكتروني --}}
        @if($user->is_owner)
        <li class="{{ request()->routeIs('online-store.*') ? 'active' : '' }}">
            <a href="#storeSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('online-store.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-store"></i>
                <span>المتجر الإلكتروني</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('online-store.*') ? 'show' : '' }}" id="storeSubmenu">
                <li class="{{ request()->routeIs('online-store.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('online-store.dashboard') }}">لوحة المتجر</a>
                </li>
                <li class="{{ request()->routeIs('online-store.settings') ? 'active' : '' }}">
                    <a href="{{ route('online-store.settings') }}">الإعدادات</a>
                </li>
            </ul>
        </li>
        @endif

        {{-- إدارة الكافيه --}}
        @if($user->is_owner)
        <li class="{{ request()->routeIs('cafe.*') ? 'active' : '' }}">
            <a href="#cafeSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('cafe.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-coffee"></i>
                <span>إدارة الكافيه</span>
            </a>
<ul class="collapse list-unstyled {{ request()->routeIs('cafe.*') ? 'show' : '' }}" id="cafeSubmenu">
                <li class="{{ request()->routeIs('cafe.index') ? 'active' : '' }}">
                    <a href="{{ route('cafe.index') }}">لوحة الكافيه</a>
                </li>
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
                    <a href="{{ route('cafe.reports') }}">التقارير</a>
                </li>
                <li class="{{ request()->routeIs('cafe.settings') ? 'active' : '' }}">
                    <a href="{{ route('cafe.settings') }}">الإعدادات</a>
                </li>
            </ul>
        </li>
        @endif

        {{-- الإعدادات --}}
        @if($user->is_owner)
        <li class="{{ request()->routeIs('roles.*') || request()->routeIs('branches.*') || request()->routeIs('shops.*') ? 'active' : '' }}">
            <a href="#settingsSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('roles.*') || request()->routeIs('branches.*') || request()->routeIs('shops.*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-cog"></i>
                <span>إعدادات النظام</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->routeIs('roles.*') || request()->routeIs('branches.*') || request()->routeIs('shops.*') ? 'show' : '' }}" id="settingsSubmenu">
                <li class="{{ request()->routeIs('shops.*') ? 'active' : '' }}">
                    <a href="{{ route('shops.index') }}">بيانات الشركة</a>
                </li>
                <li class="{{ request()->routeIs('branches.*') ? 'active' : '' }}">
                    <a href="{{ route('branches.index') }}">الفروع</a>
                </li>
                <li class="{{ request()->routeIs('roles.*') ? 'active' : '' }}">
                    <a href="{{ route('roles.index') }}">الصلاحيات</a>
                </li>
            </ul>
        </li>
        @endif
    </ul>

    <div class="sidebar-footer">
        <p class="text-center small text-muted mb-0">&copy; {{ date('Y') }} EdaraMS v1.0</p>
    </div>
</nav>
