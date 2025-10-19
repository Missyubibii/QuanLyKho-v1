<x-app-layout>
    <!-- Trong file edit.blade.php -->
    <div x-data="salesOrderForm(
            {{ $itemsJson }},
            {{ $productsJson }}
        )" class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
        <div class=" flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Chỉnh Sửa Phiếu Xuất Kho #SO-{{ $salesOrder->id }}</h1>
            <a href="{{ route('admin.sales-orders.index') }}"
                class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500">
                Quay lại
            </a>
        </div>

        <form method="POST" action="{{ route('admin.sales-orders.update', $salesOrder) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="customer_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Khách hàng</label>
                    <select id="customer_id" name="customer_id"
                        class="mt-1 block w-full form-select rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id', $salesOrder->customer_id) == $customer->id)>{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="order_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ngày xuất</label>
                    <input type="date" id="order_date" name="order_date"
                        value="{{ old('order_date', $salesOrder->order_date) }}"
                        class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                </div>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Chi tiết sản phẩm</h3>
                <div class="space-y-4">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex items-end gap-4 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                            <div class="flex-grow">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sản phẩm</label>
                                <select x-model="item.product_id" :name="`items[${index}][product_id]`" @change="updatePrice(item)"
                                    class="mt-1 block w-full form-select rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500" required>
                                    <option value="">-- Chọn sản phẩm --</option>
                                    <template x-for="product in products" :key="product.id">
                                        <option :value="product.id" x-text="`${product.name} (Tồn: ${product.quantity})`"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="w-28">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Số lượng</label>
                                <input type="number" x-model.number="item.quantity" :name="`items[${index}][quantity]`" min="1"
                                    class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500" required>
                            </div>
                            <div class="w-40">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Đơn giá</label>
                                <input type="number" x-model.number="item.price" :name="`items[${index}][price]`" step="1000" min="0"
                                    class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500" required>
                            </div>
                            <button type="button" @click="removeItem(index)" class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">&times;</button>
                        </div>
                    </template>
                </div>
                @error('items') <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span> @enderror
                <button type="button" @click="addItem" class="mt-4 px-4 py-2 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600">
                    Thêm sản phẩm
                </button>
            </div>

            <div class="flex justify-end gap-4 pt-6 mt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('admin.sales-orders.index') }}" class="px-6 py-2 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500">Hủy</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Cập nhật</button>
            </div>
        </form>
    </div>
    <script>
        function salesOrderForm(initialItems = [], allProducts = []) {
            return {
                items: initialItems.length > 0 ? initialItems : [{ product_id: '', quantity: 1, price: 0 }],
                products: allProducts,
                addItem() {
                    this.items.push({ product_id: '', quantity: 1, price: 0.00 });
                },
                removeItem(index) {
                    if (this.items.length > 1) this.items.splice(index, 1);
                },
                updatePrice(item) {
                    const product = this.products.find(p => p.id == item.product_id);
                    if (product) {
                        item.price = product.price_sell;
                    }
                }
            }
        }
    </script>
</x-app-layout>
