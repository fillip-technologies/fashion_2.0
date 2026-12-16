<nav class="flex-1 overflow-y-auto py-6">
    <!-- NAVIGATION TITLE -->
    <div class="px-6 mb-6">
        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400/80">
            Main Navigation
        </p>
        <div class="h-px bg-gradient-to-r from-gray-200 to-transparent mt-2"></div>
    </div>

    <!-- DASHBOARD -->
    <a href="{{ url('/admin/dashboard') }}"
        class="sidebar-link group relative flex items-center gap-3 px-6 py-2.5 mx-3 rounded-xl transition-all duration-200 {{ request()->is('admin/dashboard') ? 'active bg-gradient-to-r from-primary/10 to-transparent text-primary shadow-sm' : 'text-gray-500 hover:bg-gray-50/80 hover:text-primary' }}">
        <i
            class="fas fa-chart-line w-5 text-lg transition-all duration-200 {{ request()->is('admin/dashboard') ? 'text-primary scale-110' : 'text-gray-400 group-hover:text-primary group-hover:scale-110' }}"></i>
        <span class="text-sm font-medium">Dashboard</span>
        @if (request()->is('admin/dashboard'))
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-primary rounded-r-full"></div>
        @endif
    </a>

    <!-- PERFORMANCE METRICS -->
    <a href="{{ route('admin.analytics.performance') }}"
        class="sidebar-link group relative flex items-center gap-3 px-6 py-2.5 mx-3 mt-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.analytics.performance') ? 'active bg-gradient-to-r from-primary/10 to-transparent text-primary shadow-sm' : 'text-gray-500 hover:bg-gray-50/80 hover:text-primary' }}">
        <i
            class="fas fa-chart-pie w-5 text-lg transition-all duration-200 {{ request()->routeIs('admin.analytics.performance') ? 'text-primary scale-110' : 'text-gray-400 group-hover:text-primary group-hover:scale-110' }}"></i>
        <span class="text-sm font-medium">Performance Metrics</span>
        @if (request()->routeIs('admin.analytics.performance'))
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-primary rounded-r-full"></div>
        @endif
    </a>

    <!-- USERS -->
    <a href="{{ route('admin.users.list') }}"
        class="sidebar-link group relative flex items-center gap-3 px-6 py-2.5 mx-3 mt-3 rounded-xl transition-all duration-200 {{ request()->is('admin/user*') ? 'active bg-gradient-to-r from-primary/10 to-transparent text-primary shadow-sm' : 'text-gray-500 hover:bg-gray-50/80 hover:text-primary' }}">
        <i
            class="fas fa-users w-5 text-lg transition-all duration-200 {{ request()->is('admin/user*') ? 'text-primary scale-110' : 'text-gray-400 group-hover:text-primary group-hover:scale-110' }}"></i>
        <span class="text-sm font-medium">Users</span>
        @if (request()->is('admin/user*'))
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-primary rounded-r-full"></div>
        @endif
    </a>

    <!-- PRODUCTS -->
    <a href="{{ route('admin.product.index') }}"
        class="sidebar-link group relative flex items-center gap-3 px-6 py-2.5 mx-3 mt-3 rounded-xl transition-all duration-200 {{ request()->is('admin/product*') ? 'active bg-gradient-to-r from-primary/10 to-transparent text-primary shadow-sm' : 'text-gray-500 hover:bg-gray-50/80 hover:text-primary' }}">
        <i
            class="fas fa-box w-5 text-lg transition-all duration-200 {{ request()->is('admin/product*') ? 'text-primary scale-110' : 'text-gray-400 group-hover:text-primary group-hover:scale-110' }}"></i>
        <span class="text-sm font-medium">Products</span>
        @if (request()->is('admin/product*'))
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-primary rounded-r-full"></div>
        @endif
    </a>

    <!-- ORDERS -->
    <a href="{{ route('admin.orders.index') }}"
        class="sidebar-link group relative flex items-center gap-3 px-6 py-2.5 mx-3 mt-3 rounded-xl transition-all duration-200 {{ request()->is('admin/order*') ? 'active bg-gradient-to-r from-primary/10 to-transparent text-primary shadow-sm' : 'text-gray-500 hover:bg-gray-50/80 hover:text-primary' }}">
        <i
            class="fas fa-shopping-bag w-5 text-lg transition-all duration-200 {{ request()->is('admin/order*') ? 'text-primary scale-110' : 'text-gray-400 group-hover:text-primary group-hover:scale-110' }}"></i>
        <span class="text-sm font-medium">Orders</span>
        @if (request()->is('admin/order*'))
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-primary rounded-r-full"></div>
        @endif
    </a>

    <!-- QUERY -->
    <a href="{{ url('admin/query/list') }}"
        class="sidebar-link group relative flex items-center gap-3 px-6 py-2.5 mx-3 mt-3 rounded-xl transition-all duration-200 {{ request()->is('admin/query*') ? 'active bg-gradient-to-r from-primary/10 to-transparent text-primary shadow-sm' : 'text-gray-500 hover:bg-gray-50/80 hover:text-primary' }}">
        <i
            class="fas fa-envelope w-5 text-lg transition-all duration-200 {{ request()->is('admin/query*') ? 'text-primary scale-110' : 'text-gray-400 group-hover:text-primary group-hover:scale-110' }}"></i>
        <span class="text-sm font-medium">Query</span>
        @if (request()->is('admin/query*'))
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-primary rounded-r-full"></div>
        @endif
    </a>


    <!-- CMS SETTINGS -->
    <a href="{{ route('admin.cms.landing') }}"
        class="sidebar-link group relative flex items-center gap-3 px-6 py-2.5 mx-3 mt-3 rounded-xl transition-all duration-200 {{ request()->is('admin/cms*') ? 'active bg-gradient-to-r from-primary/10 to-transparent text-primary shadow-sm' : 'text-gray-500 hover:bg-gray-50/80 hover:text-primary' }}">
        <i
            class="fas fa-sliders-h w-5 text-lg transition-all duration-200 {{ request()->is('admin/cms*') ? 'text-primary scale-110' : 'text-gray-400 group-hover:text-primary group-hover:scale-110' }}"></i>
        <span class="text-sm font-medium">CMS Settings</span>
        @if (request()->is('admin/cms*'))
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-primary rounded-r-full"></div>
        @endif
    </a>

    <!-- DIVIDER -->
    <div class="px-6 my-6">
        <div class="h-px bg-gradient-to-r from-gray-200 to-transparent"></div>
    </div>
</nav>
