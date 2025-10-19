<x-app-layout>
    <div x-data="purchaseOrderForm()"
        @beforeunload.window="if (hasUnsavedChanges) $event.returnValue = 'You have unsaved changes. Are you sure you want to leave?';"
        class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Tạo Phiếu Nhập Kho Mới</h1>

        <form x-ref="form" action="{{ route('admin.purchase-orders.store') }}" method="POST"
            @submit="hasUnsavedChanges = false">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="supplier_id" class="block font-medium">Nhà Cung Cấp</label>
                    <select name="supplier_id" id="supplier_id" class="mt-1 block w-full rounded-lg" required
                        @change="hasUnsavedChanges = true">
                        <option value="">Chọn nhà cung cấp</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="order_date" class="block font-medium">Ngày Đặt Hàng</label>
                    <input type="date" name="order_date" id="order_date" value="{{ date('Y-m-d') }}"
                        class="mt-1 block w-full rounded-lg" required @change="hasUnsavedChanges = true">
                </div>
            </div>

            <h2 class="text-xl font-semibold mb-4">Chi tiết sản phẩm</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-2">Sản phẩm</th>
                            <th class="px-4 py-2">Số lượng</th>
                            <th class="px-4 py-2">Giá nhập</th>
                            <th class="px-4 py-2">Thành tiền</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in items" :key="index">
                            <tr @change="hasUnsavedChanges = true">
                                <td class="p-2">
                                    <select :name="`items[${index}][product_id]`" class="w-full rounded-lg" required>
                                        <option value="">Chọn sản phẩm</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="p-2"><input type="number" :name="`items[${index}][quantity]`"
                                        x-model.number="item.quantity" class="w-24 rounded-lg" min="1" required></td>
                                <td class="p-2"><input type="number" :name="`items[${index}][price]`"
                                        x-model.number="item.price" class="w-32 rounded-lg" min="0" step="1000"
                                        required></td>
                                <td class="p-2" x-text="formatCurrency(item.quantity * item.price)"></td>
                                <td class="p-2"><button type="button" @click="removeItem(index)" class="text-red-500">
                                        <svg class="text-red-600 dark:text-red-400" xmlns="http://www.w3.org/2000/svg"
                                            width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 6h18"></path>
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                            <line x1="10" x2="10" y1="11" y2="17"></line>
                                            <line x1="14" x2="14" y1="11" y2="17"></line>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <button type="button" @click="addItem()" class="mt-4 bg-gray-200 text-gray-700 py-2 px-4 rounded-lg">Thêm
                sản phẩm</button>
            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('admin.purchase-orders.index') }}" @click.prevent="confirmLeave($event)"
                    class="bg-gray-600 text-white font-bold py-2 px-4 rounded-lg">Hủy</a>
                <div class="text-right">
                    <h3 class="text-2xl font-bold">Tổng cộng: <span x-text="formatCurrency(total)"></span></h3>
                    <button type="submit" class="mt-4 bg-blue-600 text-white font-bold py-2 px-6 rounded-lg">Lưu Phiếu
                        Nhập</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        function purchaseOrderForm() {
            return {
                items: [{ product_id: '', quantity: 1, price: 0 }],
                hasUnsavedChanges: false,
                addItem() {
                    this.items.push({ product_id: '', quantity: 1, price: 0 });
                    this.hasUnsavedChanges = true;
                },
                removeItem(index) {
                    this.items.splice(index, 1);
                    this.hasUnsavedChanges = true;
                },
                get total() {
                    return this.items.reduce((sum, item) => sum + (item.quantity * item.price), 0);
                },
                formatCurrency(value) {
                    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
                },
                confirmLeave(event) {
                    if (this.hasUnsavedChanges) {
                        if (!confirm('Bạn có thay đổi chưa lưu. Bạn có chắc chắn muốn rời đi?')) {
                            event.preventDefault();
                        } else {
                            window.location.href = event.target.href;
                        }
                    } else {
                        window.location.href = event.target.href;
                    }
                }
            }
        }
    </script>
</x-app-layout>
