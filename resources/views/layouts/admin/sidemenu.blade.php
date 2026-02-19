<!-- Menu -->

<aside id="layout-menu" class="layout-menu menu-vertical menu">
    <div class="app-brand demo ">
    <a href="{{ url('admin/configurations') }}" class="app-brand-link">
        <span class="app-brand-logo demo">
        <span class="text-primary">
            <img src="{{asset('assets/img/favicon/logo-name.png')}}" style="height:48px;"  />
            
        </span>
        </span>
        {{-- <span class="app-brand-text demo menu-text fw-bold ms-3">Vuexy</span> --}}
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
        <i class="icon-base ti menu-toggle-icon d-none d-xl-block"></i>
        <i class="icon-base ti tabler-x d-block d-xl-none"></i>
    </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
     <!-- Dashboards -->
     <ul class="menu-inner py-1">
        <li class="menu-item {{ request()->is('admin') ? 'active' : '' }}">
            <a href="{{url('/')}}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-smart-home"></i>
                <div data-i18n="Dashboard">Dashboard</div>
            </a>
        </li>
        <li class="menu-item {{ request()->is('admin/configurations*') ? 'active' : '' }}">
            <a href="{{ url('admin/configurations') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-settings"></i>
                <div>Configurations</div>
            </a>
        </li>
        <li class="menu-item {{ request()->is('admin/candidates*') ? 'active' : '' }}">
            <a href="{{ url('admin/candidates') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-users"></i>
                <div>Candidates</div>
            </a>
        </li>
        <li class="menu-item {{ request()->is('admin/employees*') ? 'active' : '' }}">
            <a href="{{ url('admin/employees') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-users"></i>
                <div>Employees</div>
            </a>
        </li>
     </ul>
    </ul>
</aside>

<div class="menu-mobile-toggler d-xl-none rounded-1">
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large text-bg-secondary p-2 rounded-1">
    <i class="ti tabler-menu icon-base"></i>
    <i class="ti tabler-chevron-right icon-base"></i>
    </a>
</div>
<!-- / Menu -->