<x-app-layout>
    {{-- Bắt đầu: Các thẻ thống kê chính --}}
    <div class="px-4 pb-10">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">

            <a href="{{ route('admin.products.index') }}"
                class="block rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition-transform duration-200 ease-in-out hover:scale-105 active:scale-95 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Tổng số sản phẩm</span>
                        <h4 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $productCount ?? 0 }}</h4>
                    </div>
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900/50">
                        <svg class="text-blue-600 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg" width="21"
                            height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M2.97 12.92A2 2 0 0 0 2 14.63v3.24a2 2 0 0 0 .97 1.71l3 1.8a2 2 0 0 0 2.06 0L12 19v-5.5l-5-3-4.03 2.42Z">
                            </path>
                            <path d="m7 16.5-4.74-2.85"></path>
                            <path d="m7 16.5 5-3"></path>
                            <path d="M7 16.5v5.17"></path>
                            <path
                                d="M12 13.5V19l3.97 2.38a2 2 0 0 0 2.06 0l3-1.8a2 2 0 0 0 .97-1.71v-3.24a2 2 0 0 0-.97-1.71L17 10.5l-5 3Z">
                            </path>
                            <path d="m17 16.5-5-3"></path>
                            <path d="m17 16.5 4.74-2.85"></path>
                            <path d="M17 16.5v5.17"></path>
                            <path
                                d="M7.97 4.42A2 2 0 0 0 7 6.13v4.37l5 3 5-3V6.13a2 2 0 0 0-.97-1.71l-3-1.8a2 2 0 0 0-2.06 0l-3 1.8Z">
                            </path>
                            <path d="M12 8 7.26 5.15"></path>
                            <path d="m12 8 4.74-2.85"></path>
                            <path d="M12 13.5V8"></path>
                        </svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('admin.suppliers.index') }}"
                class="block rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition-transform duration-200 ease-in-out hover:scale-105 active:scale-95 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Tổng số nhà cung cấp</span>
                        <h4 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $supplierCount ?? 0 }}</h4>
                    </div>
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-full bg-green-100 dark:bg-green-900/50">
                        <svg class="h-6 w-6 text-green-600 dark:text-green-400" xmlns="http://www.w3.org/2000/svg"
                            width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                </div>
            </a>

            <div
                class="block rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition-transform duration-200 ease-in-out hover:scale-105 active:scale-95 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Cảnh báo tồn kho</span>
                        <h4 class="mt-2 text-3xl font-bold text-red-500 dark:text-red-400">
                            {{ $lowStockProducts->count() }}
                        </h4>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/50">
                        <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div
                class="block rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition-transform duration-200 ease-in-out hover:scale-105 active:scale-95 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Tổng giá trị kho</span>
                        <h4 class="mt-2 text-3xl font-bold text-yellow-500 dark:text-yellow-400">
                            {{ number_format($totalValue ?? 0, 0, ',', '.') }} đ
                        </h4>
                    </div>
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-full bg-yellow-100 dark:bg-yellow-900/50">
                        <svg class="text-yellow-600 dark:text-yellow-400" xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" x2="12" y1="2" y2="22"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </div>
                </div>
            </div>

        </div>
    </div>
    {{-- Kết thúc: Các thẻ thống kê chính --}}


    {{-- Bắt đầu: Bảng cảnh báo tồn kho thấp --}}
    <div class="px-4 pb-10">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700">
            <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Bảng cảnh báo tồn kho thấp</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Các sản phẩm có số lượng hiện tại thấp hơn mức tối thiểu.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th
                                class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                Sản phẩm (SKU)</th>
                            <th
                                class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                Tồn kho</th>
                            <th
                                class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                Mức tối thiểu</th>
                            <th
                                class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                        @forelse ($lowStockProducts as $product)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900 dark:text-white">{{ $product->name }}</div>
                                    <div class="text-gray-500 dark:text-gray-400 text-xs">{{ $product->sku }}</div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-red-600 dark:text-red-400">
                                    {{ $product->quantity }}
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                    {{ $product->min_stock }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                        class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 font-medium">
                                        Sửa
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                    <div class="flex flex-col items-center">
                                        <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <h3 class="mt-2 font-semibold text-gray-900 dark:text-white">Tuyệt vời!</h3>
                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                            Không có sản phẩm nào sắp hết hàng.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- Kết thúc: Bảng cảnh báo tồn kho thấp --}}
</x-app-layout>
