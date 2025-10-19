<x-app-layout>
    <div x-data="{
            showModal: false,
            url: '',
            modalTitle: '',
            modalMessage: '',
            hasUnsavedChanges: false,
            ...purchaseOrderForm()
        }"
        @beforeunload.window="if (hasUnsavedChanges) $event.returnValue = 'Bạn có thay đổi chưa lưu. Bạn chắc chắn muốn rời đi?';"
        class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Chỉnh sửa Phiếu Nhập Kho
                #{{ $purchaseOrder->id }}</h1>
        </div>

        @if ($errors->any())
            <div
                class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 dark:bg-red-900 dark:text-red-300 rounded-lg">
                <strong class="font-bold">Có lỗi xảy ra!</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- THÊM ID CHO FORM ĐỂ DỄ DÀNG XỬ LÝ --}}
        <form id="purchase-order-form" action="{{ route('admin.purchase-orders.update', $purchaseOrder) }}"
            method="POST" @submit="hasUnsavedChanges = false">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="supplier_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nhà Cung
                        Cấp</label>
                    <select name="supplier_id" id="supplier_id"
                        class="mt-1 block w-full form-select rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600"
                        required @input="hasUnsavedChanges = true">
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(old('supplier_id', $purchaseOrder->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="order_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ngày Đặt
                        Hàng</label>
                    <input type="date" name="order_date" id="order_date"
                        value="{{ old('order_date', $purchaseOrder->order_date) }}"
                        class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600"
                        required @input="hasUnsavedChanges = true">
                </div>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Chi tiết sản phẩm</h3>
                <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                    <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700 table-fixed">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200 w-1/2">Sản
                                    phẩm</th>
                                <th class="px-6 py-3 text-center font-semibold text-gray-600 dark:text-gray-200 w-24">Số
                                    lượng</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-200 w-32">Giá
                                    nhập</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-200 w-32">
                                    Thành tiền</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-200 w-16">
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <template x-for="(item, index) in items" :key="index">
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition"
                                    @input="hasUnsavedChanges = true">
                                    <td class="px-6 py-4">
                                        <select :name="`items[${index}][product_id]`" x-model="item.product_id"
                                            class="mt-1 block w-full form-select rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500"
                                            required>
                                            <option value="">-- Chọn sản phẩm --</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}"
                                                    :selected="item.product_id === '{{ $product->id }}'">
                                                    {{ $product->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <input type="number" :name="`items[${index}][quantity]`"
                                            x-model.number="item.quantity"
                                            class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500"
                                            min="1" required>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <input type="number" :name="`items[${index}][price]`"
                                            x-model.number="item.price"
                                            class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-600 dark:text-white dark:border-gray-500"
                                            min="0" step="1000" required>
                                    </td>
                                    <td class="px-6 py-4 text-right font-semibold text-indigo-600 dark:text-indigo-400"
                                        x-text="formatCurrency(item.quantity * item.price)"></td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" @click="removeItem(index)"
                                            class="text-red-600 hover:text-red-800 dark:text-red-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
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
                <button type="button" @click="addItem()"
                    class="mt-4 px-4 py-2 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600">Thêm sản
                    phẩm</button>
            </div>

            <div class="flex justify-between items-center pt-6 mt-6 border-t border-gray-200 dark:border-gray-700">
                <div>
                    <button type="button"
                        @click="showModal = true; url = '{{ route('admin.purchase-orders.index') }}'; modalTitle = 'Xác nhận rời đi'; modalMessage = 'Bạn có thay đổi chưa lưu. Bạn có chắc chắn muốn hủy và quay lại danh sách không?'"
                        class="px-6 py-2 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500">
                        Hủy
                    </button>
                </div>
                <div class="text-right">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Tổng cộng: <span
                            x-text="formatCurrency(total)"></span></h3>
                    {{--
                    THAY ĐỔI: Nút "Cập nhật" giờ là type="button" và kích hoạt modal xác nhận.
                    --}}
                    <button type="button"
                        @click="showModal = true; modalTitle = 'Xác nhận cập nhật'; modalMessage = 'Bạn có chắc chắn muốn cập nhật phiếu nhập kho này không?'; isSubmittingForm = true;"
                        class="mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Cập nhật Phiếu
                        Nhập</button>
                </div>
            </div>
        </form>

        {{--
        THAY ĐỔI: Modal được cập nhật để xử lý cả hai trường hợp: rời đi và cập nhật form.
        --}}
        <div x-show="showModal" x-cloak @keydown.escape.window="showModal = false"
            class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50" style="display: none;">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
                <div class="mt-3 text-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100" x-text="modalTitle"></h3>
                    <div class="mt-2 px-7 py-3">
                        <p class="text-sm text-gray-500 dark:text-gray-400" x-text="modalMessage"></p>
                    </div>
                    <div class="items-center px-4 py-3">
                        <button @click="showModal = false"
                            class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 text-base font-medium rounded-lg shadow-sm hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-300 mr-2">
                            Không
                        </button>
                        {{--
                        Nút này sẽ là link nếu là hành động rời đi, hoặc là nút submit nếu là hành động cập nhật.
                        --}}
                        <template x-if="isSubmittingForm">
                            <button type="submit" form="purchase-order-form"
                                class="px-4 py-2 bg-blue-600 text-white text-base font-medium rounded-lg shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Có, cập nhật ngay
                            </button>
                        </template>
                        <template x-if="!isSubmittingForm">
                            <a :href="url"
                                class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-lg shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                                Có, chắc chắn
                            </a>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.purchaseOrderItems = @json($purchaseOrder->items->map(fn($item) => [
            'product_id' => (string) ($item->product_id ?? ''),
            'quantity' => (int) ($item->quantity ?? 1),
            'price' => (float) ($item->price ?? 0)
        ]) ?? []);

        function purchaseOrderForm() {
            return {
                items: window.purchaseOrderItems || [],
                isSubmittingForm: false, // Cờ để phân biệt hành động
                addItem() {
                    this.items.push({ product_id: '', quantity: 1, price: 0 });
                    this.hasUnsavedChanges = true;
                },
                removeItem(index) {
                    if (this.items.length > 1) {
                        this.items.splice(index, 1);
                        this.hasUnsavedChanges = true;
                    }
                },
                get total() {
                    return this.items.reduce((sum, item) => sum + (item.quantity * item.price), 0);
                },
                formatCurrency(value) {
                    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
                }
            }
        }
    </script>
</x-app-layout>
