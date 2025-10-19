<aside class="fixed z-40 inset-y-0 left-0 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700
        shadow-lg flex flex-col transition-all duration-300" :class="expanded ? 'w-64' : 'w-20'">

    <!-- Logo -->
    <div class="flex items-center justify-center h-16 border-b border-gray-200 dark:border-gray-700">
        <span class="text-xl font-bold text-indigo-600 dark:text-indigo-400" x-show="expanded" x-transition>
            KhoAdmin
        </span>
        <span class="text-indigo-600 text-2xl" x-show="!expanded" x-transition><svg xmlns="http://www.w3.org/2000/svg"
                width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#555156" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path
                    d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35A2 2 0 0 1 3.26 6.5l8-3.2a2 2 0 0 1 1.48 0l8 3.2A2 2 0 0 1 22 8.35Z">
                </path>
                <path d="M6 18h12"></path>
                <path d="M6 14h12"></path>
                <rect width="12" height="12" x="6" y="10"></rect>
            </svg></span>
    </div>

    <!-- Navigation -->
    @php
        $menu = [
            [
                'name' => 'Trang chính',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect></svg>',
                'route' => 'dashboard'
            ],
            [
                'name' => 'Quản lý sản phẩm',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path><path d="m3.3 7 8.7 5 8.7-5"></path><path d="M12 22V12"></path></svg>',
                'route' => 'admin.products.index'
            ],
            [
                'name' => 'Nhà cung cấp',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
                'route' => 'admin.suppliers.index'
            ],
            [
                'name' => 'Danh mục sản phẩm',
                'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 7h18M3 12h18M3 17h18"/></svg>',
                'route' => 'admin.categories.index'
            ],
            [
                'name' => 'Quản lý Khách hàng',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"></circle><path d="M20 21a8 8 0 0 0-16 0"></path></svg>',
                'route' => 'admin.customers.index'
            ],
            [
                'name' => 'Quản lý phiếu nhập kho',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M9 14h6"></path><path d="M12 17v-6"></path></svg>',
                'route' => 'admin.purchase-orders.index'
            ],
            [
                'name' => 'Quản lý phiếu xuất kho',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M9 14h6"></path></svg>',
                'route' => 'admin.sales-orders.index'
            ],
            [
                'name' => 'Lịch sử tồn kho',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path></svg>',
                'route' => 'admin.inventory-movements.index'
            ],
            [
                'name' => 'Báo cáo',
                'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 3h18v18H3V3zm4 14h4v-4H7v4zm6-8h4V5h-4v4z"/></svg>',
                'route' => 'admin.reports.index'
            ],
        ];
    @endphp

    <nav class="flex-1 overflow-y-auto mt-4 space-y-4">
        @foreach ($menu as $item)
            <a href="{{ route($item['route']) }}"
                class="flex items-center gap-3 px-4 py-2 mx-2 rounded-md
                                        text-gray-700 dark:text-gray-300 hover:bg-indigo-50 hover:text-indigo-600
                                        dark:hover:bg-gray-700 transition-all duration-150
                                    {{ request()->routeIs($item['route']) ? 'bg-indigo-100 dark:bg-gray-700 text-indigo-600' : '' }}"
                :class="expanded ? '' : 'justify-center'">
                {!! $item['icon'] !!}
                <span x-show="expanded" x-transition>{{ $item['name'] }}</span>
            </a>
        @endforeach
    </nav>
</aside>
