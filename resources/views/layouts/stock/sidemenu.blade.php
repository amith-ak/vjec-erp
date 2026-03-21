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
        
            <li class="menu-item">
                <a href="{{url('/employee')}}" class="menu-link">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i>
                    &nbsp;
                    <div data-i18n="Back to Main Menu" style="color: #121212!important;">
                        <strong style="color: #121212!important;">
                            Back to Main Menu
                        </strong>
                    </div>
                </a>
            </li>
            <li class="menu-item {{ request()->is('admin') ? 'active' : '' }}">
                <a href="{{url('/')}}" class="menu-link">
                   <i class="menu-icon icon-base ti tabler-smart-home"></i>
                    <div data-i18n="Dashboard">Dashboard</div>
                </a>
            </li>
        
            <li class="menu-item {{ request()->routeIs('asset-types.*') ? 'active' : '' }}">
                <a href="{{ route('asset-types.index') }}" class="menu-link">
                 
                 <i class="menu-icon ti ti-tags"></i>
                    &nbsp;
                    <div data-i18n="Asset Types" style="color: #121212!important;">
                        <strong style="color: #121212!important;">Asset Types</strong>
                    </div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('categories.*','subcategories.*','racks.*','bins.*') ? 'active open' : '' }}">
                <a href="#" class="menu-link menu-toggle">
                    <i class="menu-icon icon-base ti tabler-settings"></i>&nbsp;
                    <div><strong>Settings</strong></div>
                </a>

                <ul class="menu-sub">

                <li class="menu-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <a href="{{ route('categories.index') }}" class="menu-link">
                            <i class="fas fa-sitemap"></i>&nbsp; Categories
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('subcategories.*') ? 'active' : '' }}">
                        <a href="{{ route('subcategories.index') }}" class="menu-link">
                            <i class="fas fa-code-branch"></i>&nbsp; Subcategories
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('racks.*') ? 'active' : '' }}">
                        <a href="{{ route('racks.index') }}" class="menu-link">
                            <i class="fas fa-archive"></i>&nbsp; Racks
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('bins.*') ? 'active' : '' }}">
                        <a href="{{ route('bins.index') }}" class="menu-link">
                            <i class="fas fa-inbox"></i>&nbsp; Bins
                        </a>
                    </li>

                </ul>
            </li>

            <li class="menu-item {{ request()->routeIs('measurements.*') ? 'active' : '' }}">
                <a href="{{ route('measurements.index') }}" class="menu-link">
                    <i class="fas fa-ruler"></i>&nbsp;
                    <div data-i18n="Measurements" style="color: #121212!important;">
                        <strong style="color: #121212!important;">Measurements</strong>
                    </div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('tax-titles.*') ? 'active' : '' }}">
                <a href="{{ route('tax-titles.index') }}" class="menu-link">
                    <i class="fas fa-percent"></i>&nbsp;
                    <div data-i18n="Tax" style="color: #121212!important;">
                        <strong style="color: #121212!important;">Tax</strong>
                    </div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('buildings.*') ? 'active' : '' }}">
                <a href="{{ route('buildings.index') }}" class="menu-link">
                    <i class="fas fa-building"></i>&nbsp;
                    <div data-i18n="Buildings" style="color: #121212!important;">
                        <strong style="color: #121212!important;">Buildings</strong>
                    </div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('locations.*') ? 'active' : '' }}">
                <a href="{{ route('locations.index') }}" class="menu-link">
                    <i class="fas fa-map-marker-alt"></i>&nbsp;
                    <div data-i18n="Locations" style="color: #121212!important;">
                        <strong style="color: #121212!important;">Locations</strong>
                    </div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('labs.*') ? 'active' : '' }}">
                <a href="{{ route('labs.index') }}" class="menu-link">
                    <i class="fas fa-flask"></i>&nbsp;
                    <div data-i18n="Labs" style="color: #121212!important;">
                        <strong style="color: #121212!important;">Labs</strong>
                    </div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('brands.*') ? 'active' : '' }}">
                <a href="{{ route('brands.index') }}" class="menu-link">
                    <i class="fas fa-trademark"></i>&nbsp;
                    <div data-i18n="Brands" style="color: #121212!important;">
                        <strong style="color: #121212!important;">Brands</strong>
                    </div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                <a href="{{ route('suppliers.index') }}" class="menu-link">
                    <i class="fas fa-truck"></i>&nbsp;
                    <div data-i18n="Suppliers" style="color: #121212!important;">
                        <strong style="color: #121212!important;">Suppliers</strong>
                    </div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                <a href="{{ route('purchases.index') }}" class="menu-link">
                    <i class="fas fa-shopping-cart"></i>&nbsp;
                    <div data-i18n="Purchase" style="color: #121212!important;">
                        <strong style="color: #121212!important;">Purchase</strong>
                    </div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('assignments.*') ? 'active' : '' }}">
                <a href="{{ route('assignments.index') }}" class="menu-link">
                    <i class="fas fa-share-alt"></i>&nbsp;
                    <div data-i18n="Item Assignment" style="color: #121212!important;">
                        <strong style="color: #121212!important;">Item Assignment</strong>
                    </div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('items.*') ? 'active' : '' }}">
                <a href="{{ route('items.index') }}" class="menu-link">
                    <i class="fas fa-clipboard-list"></i>&nbsp;
                    <div data-i18n="Item" style="color: #121212!important;">
                        <strong style="color: #121212!important;">Items</strong>
                    </div>
                </a>
            </li>
       
    </ul>
</aside>

<div class="menu-mobile-toggler d-xl-none rounded-1">
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large text-bg-secondary p-2 rounded-1">
    <i class="ti tabler-menu icon-base"></i>
    <i class="ti tabler-chevron-right icon-base"></i>
    </a>
</div>
<!-- / Menu -->