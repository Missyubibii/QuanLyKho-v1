<x-app-layout>
    <div x-data='{
            activeTab: "inventory",
            showDetailsModal: false,
            detailsModalTitle: "",
            isLoadingDetails: false,
            productDetails: { inventoryMovements: [] },

            // === THAY ĐỔI QUAN TRỌNG 1: Lưu dữ liệu vào Alpine.js ===
            allProducts: @json($products),
            allMovements: @json($movementSummary),

            // Biến cho sắp xếp
            inventorySortKey: "name",
            inventorySortDir: "asc",
            movementSortKey: "name",
            movementSortDir: "asc",

            // Hàm sắp xếp
            sortBy(key, type) {
                if (type === "inventory") {
                    if (this.inventorySortKey === key) {
                        this.inventorySortDir = this.inventorySortDir === "asc" ? "desc" : "asc";
                    } else {
                        this.inventorySortKey = key;
                        this.inventorySortDir = "asc";
                    }
                } else {
                    if (this.movementSortKey === key) {
                        this.movementSortDir = this.movementSortDir === "asc" ? "desc" : "asc";
                    } else {
                        this.movementSortKey = key;
                        this.movementSortDir = "asc";
                    }
                }
            },

            // === THAY ĐỔI QUAN TRỌNG 2: Computed Property để sắp xếp dữ liệu ===
            get sortedProducts() {
                let sorted = [...this.allProducts];
                sorted.sort((a, b) => {
                    let valA = a[this.inventorySortKey];
                    let valB = b[this.inventorySortKey];

                    if (typeof valA === "string") {
                        valA = valA.toLowerCase();
                        valB = valB.toLowerCase();
                    }

                    if (valA < valB) return this.inventorySortDir === "asc" ? -1 : 1;
                    if (valA > valB) return this.inventorySortDir === "asc" ? 1 : -1;
                    return 0;
                });
                return sorted;
            },

            get sortedMovements() {
                let sorted = [...this.allMovements];
                sorted.sort((a, b) => {
                    let valA, valB;
                    if (this.movementSortKey === "name") {
                        valA = a.product.name.toLowerCase();
                        valB = b.product.name.toLowerCase();
                    } else {
                        valA = a[this.movementSortKey];
                        valB = b[this.movementSortKey];
                    }

                    if (typeof valA === "string") {
                        valA = valA.toLowerCase();
                        valB = valB.toLowerCase();
                    }

                    if (valA < valB) return this.movementSortDir === "asc" ? -1 : 1;
                    if (valA > valB) return this.movementSortDir === "asc" ? 1 : -1;
                    return 0;
                });
                return sorted;
            },

            // Hàm mở modal chi tiết
            openDetailsModal(productId) {
                this.isLoadingDetails = true;
                this.detailsModalTitle = "Đang tải...";
                this.showDetailsModal = true;
                this.productDetails = { inventoryMovements: [] };

                fetch(`/admin/reports/product/${productId}/details`)
                    .then(response => response.json())
                    .then(data => {
                        this.productDetails = data;
                        this.detailsModalTitle = `Lịch sử tồn kho: ${data.name}`;
                    })
                    .catch(error => console.error("Error:", error))
                    .finally(() => {
                        this.isLoadingDetails = false;
                    });
            }
        }' class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Báo cáo & Thống kê</h1>
        </div>

        <!-- Tab Buttons -->
        <div class="border-b border-gray-200 dark:border-gray-700">
            <nav class="-mb-px flex space-x-8">
                <button @click="activeTab = 'inventory'"
                    :class="activeTab === 'inventory' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                    Báo cáo Tồn kho
                </button>
                <button @click="activeTab = 'movements'"
                    :class="activeTab === 'movements' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                    Báo cáo Nhập/Xuất
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="mt-6">
            <!-- Inventory Report Tab -->
            <div x-show="activeTab === 'inventory'" x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <!-- Filter Form for Inventory -->
                <form method="GET" class="mb-6 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tìm kiếm</label>
                            <input type="text" name="search" placeholder="Tên, SKU, NCC..."
                                value="{{ request('search') }}"
                                class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nhà cung
                                cấp</label>
                            <select name="supplier_id"
                                class="mt-1 block w-full form-select rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500">
                                <option value="">Tất cả</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>
                                        {{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Danh mục</label>
                            <select name="category_id"
                                class="mt-1 block w-full form-select rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500">
                                <option value="">Tất cả</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                        {{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Giá bán từ</label>
                            <input type="number" name="price_from" placeholder="VNĐ" value="{{ request('price_from') }}"
                                class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Giá bán
                                đến</label>
                            <input type="number" name="price_to" placeholder="VNĐ" value="{{ request('price_to') }}"
                                class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500">
                        </div>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Lọc</button>
                        <a href="{{ route('admin.reports.index') }}"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">Xóa bộ lọc</a>
                    </div>
                </form>

                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Tồn kho hiện tại</h3>
                    {{-- CẬP NHẬT URL ĐỂ GỌI API --}}
                    <a href="/api/admin/reports/inventory/export" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium">
                        Xuất CSV
                    </a>
                </div>

                <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                    <table class="min-w-full text-xs divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th @click="sortBy('name', 'inventory')"
                                    class="px-3 py-2 text-left font-semibold text-gray-600 dark:text-gray-200 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600">
                                    Sản phẩm <span x-html="sortable('name', inventorySortKey, inventorySortDir)"></span>
                                </th>
                                <th @click="sortBy('quantity', 'inventory')"
                                    class="px-3 py-2 text-right font-semibold text-gray-600 dark:text-gray-200 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600">
                                    Tồn kho <span
                                        x-html="sortable('quantity', inventorySortKey, inventorySortDir)"></span>
                                </th>
                                <th @click="sortBy('min_stock', 'inventory')"
                                    class="px-3 py-2 text-right font-semibold text-gray-600 dark:text-gray-200 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600">
                                    Tối thiểu <span
                                        x-html="sortable('min_stock', inventorySortKey, inventorySortDir)"></span>
                                </th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-600 dark:text-gray-200">Nhà cung
                                    cấp</th>
                                <th class="px-3 py-2 text-right font-semibold text-gray-600 dark:text-gray-200">Thao tác
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <template x-for="product in sortedProducts" :key="product.id">
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <td class="px-3 py-2">
                                        <div class="font-semibold text-gray-900 dark:text-gray-100 text-xs"
                                            x-text="product.name"></div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400"
                                            x-text="'SKU: ' + product.sku"></div>
                                    </td>
                                    <td class="px-3 py-2 text-right">
                                        <span
                                            :class="product.quantity <= product.min_stock && product.min_stock > 0 ? 'font-bold text-red-600' : 'font-semibold text-gray-900 dark:text-gray-100'"
                                            x-text="product.quantity"></span>
                                    </td>
                                    <td class="px-3 py-2 text-right text-gray-600 dark:text-gray-300"
                                        x-text="product.min_stock"></td>
                                    <td class="px-3 py-2 text-gray-600 dark:text-gray-300 text-xs"
                                        x-text="product.supplier ? product.supplier.name : 'N/A'"></td>
                                    <td class="px-3 py-2 text-right space-x-2">
                                        <button @click="openDetailsModal(product.id)"
                                            class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 text-xs">Chi
                                            tiết</button>
                                        <a :href="`/admin/products/${product.id}/edit`"
                                            class="text-yellow-600 hover:text-yellow-900 dark:text-yellow-400 text-xs">Sửa</a>
                                    </td>
                                </tr>
                            </template>
                            <template x-if="!sortedProducts.length">
                                <tr>
                                    <td colspan="5" class="px-3 py-2 text-center text-gray-500 dark:text-gray-400">Không
                                        có sản phẩm nào.</td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Movements Report Tab -->
            <div x-show="activeTab === 'movements'" x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <!-- Filter Form for Movements -->
                <form method="GET" class="mb-6 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                        <div>
                            <label for="date_from" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Từ
                                ngày</label>
                            <input type="date" name="date_from" id="date_from" value="{{ $dateFrom }}"
                                class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500">
                        </div>
                        <div>
                            <label for="date_to" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Đến
                                ngày</label>
                            <input type="date" name="date_to" id="date_to" value="{{ $dateTo }}"
                                class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sản phẩm</label>
                            <select name="product_id"
                                class="mt-1 block w-full form-select rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500">
                                <option value="">Tất cả</option>
                                @foreach($allProducts as $p)
                                    <option value="{{ $p->id }}" @selected(old('product_id') == $p->id)>{{ $p->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Lý do chứa</label>
                            <input type="text" name="reason" placeholder="Nhập lý do..." value="{{ request('reason') }}"
                                class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500">
                        </div>
                        <div class="flex gap-2">
                            <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Lọc</button>
                            <a href="{{ route('admin.reports.index') }}?activeTab=movements"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">Xóa bộ lọc</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <!-- Modal Details -->
        <div x-show="showDetailsModal" x-cloak @keydown.escape.window="showDetailsModal = false"
            @click.away="showDetailsModal = false"
            class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50" style="display: none;">
            <div
                class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 shadow-lg rounded-md bg-white dark:bg-gray-800">
                <div class="mt-3">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100"
                            x-text="detailsModalTitle"></h3>
                        <button @click="showDetailsModal = false" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div x-show="isLoadingDetails" class="text-center py-4">
                        <svg class="animate-spin h-8 w-8 mx-auto text-blue-500" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        <p class="mt-2 text-gray-500">Đang tải dữ liệu...</p>
                    </div>

                    <div x-show="!isLoadingDetails"
                        class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                        <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Ngày
                                    </th>
                                    <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Loại
                                    </th>
                                    <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-200">Số
                                        lượng</th>
                                    <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Lý do
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <template x-for="movement in productDetails.inventoryMovements" :key="movement.id">
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300"
                                            x-text="new Date(movement.created_at).toLocaleString('vi-VN')"></td>
                                        <td class="px-6 py-4">
                                            <span x-show="movement.type === 'in'"
                                                class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300">Nhập
                                                kho</span>
                                            <span x-show="movement.type === 'out'"
                                                class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300">Xuất
                                                kho</span>
                                        </td>
                                        <td class="px-6 py-4 text-right font-semibold"
                                            :class="movement.type === 'in' ? 'text-green-600' : 'text-red-600'"
                                            x-text="movement.type === 'in' ? '+' + movement.quantity : '-' + movement.quantity">
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300" x-text="movement.reason">
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function sortable(key, currentKey, sortDir) {
            if (key === currentKey) {
                return sortDir === 'asc' ? '↑' : '↓';
            }
            return '';
        }
    </script>
</x-app-layout>
