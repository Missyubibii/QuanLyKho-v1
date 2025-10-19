<x-app-layout>
    <div x-data="purchaseOrderForm()" x-init="init()" class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Tạo Phiếu Nhập Kho Mới</h1>

        @if ($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                <strong class="font-bold">Có lỗi xảy ra! Hãy kiểm tra lại các trường dữ liệu.</strong>
            </div>
        @endif

        <form action="{{ route('admin.purchase-orders.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="supplier_id" class="block font-medium">Nhà Cung Cấp (*)</label>
                    <select name="supplier_id" id="supplier_id" class="mt-1 block w-full rounded-lg" required>
                        <option value="">Chọn nhà cung cấp</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="order_date" class="block font-medium">Ngày Đặt Hàng (*)</label>
                    <input type="date" name="order_date" id="order_date" value="{{ date('Y-m-d') }}"
                        class="mt-1 block w-full rounded-lg" required>
                </div>
            </div>

            <h2 class="text-xl font-semibold mb-4">Chi tiết sản phẩm</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-2">Sản phẩm (*)</th>
                            <th class="px-4 py-2">Số lượng (*)</th>
                            <th class="px-4 py-2">Giá nhập (*)</th>
                            <th class="px-4 py-2">Thành tiền</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in items" :key="index">
                            <tr>
                                <td class="p-2 flex items-center gap-2">
                                    <select :name="`items[${index}][product_id]`" class="product-selector w-full rounded-lg" required>
                                        {{-- JS sẽ điền các option vào đây --}}
                                    </select>
                                    <button type="button" @click="openCreateProductModal(index)" class="flex-shrink-0 p-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 focus:outline-none" title="Tạo sản phẩm mới">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </td>
                                <td class="p-2"><input type="number" :name="`items[${index}][quantity]`" x-model.number="item.quantity" class="w-24 rounded-lg" min="1" required></td>
                                <td class="p-2"><input type="number" :name="`items[${index}][price]`" x-model.number="item.price" class="w-32 rounded-lg" min="0" step="1000" required></td>
                                <td class="p-2" x-text="formatCurrency(item.quantity * item.price)"></td>
                                <td class="p-2"><button type="button" @click="removeItem(index)" class="text-red-500 font-bold text-lg" title="Xóa dòng">&times;</button></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <button type="button" @click="addItem()" class="mt-4 bg-gray-200 text-gray-700 py-2 px-4 rounded-lg">Thêm sản phẩm</button>
            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('admin.purchase-orders.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg">Hủy</a>
                <div class="text-right">
                    <h3 class="text-2xl font-bold">Tổng cộng: <span x-text="formatCurrency(total)"></span></h3>
                    <button type="submit" class="mt-4 bg-blue-600 text-white font-bold py-2 px-6 rounded-lg">Lưu Phiếu Nhập</button>
                </div>
            </div>
        </form>

        <div x-show="showCreateProductModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4"
            x-cloak>
            <div @click.away="showCreateProductModal = false"
                class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-md p-6">
                <h3 class="text-xl font-bold mb-4">Tạo nhanh sản phẩm</h3>
                <div class="space-y-4">
                    <div>
                        <label for="newProductName" class="block">Tên sản phẩm (*)</label>
                        <input type="text" x-model="newProductName" id="newProductName" class="w-full rounded-lg mt-1">
                        <p x-show="newProductErrors.name" x-text="newProductErrors.name"
                            class="text-red-500 text-xs mt-1"></p>
                    </div>
                    <div>
                        <label for="newProductSku" class="block">SKU (*)</label>
                        <input type="text" x-model="newProductSku" id="newProductSku" class="w-full rounded-lg mt-1">
                        <p x-show="newProductErrors.sku" x-text="newProductErrors.sku"
                            class="text-red-500 text-xs mt-1"></p>
                    </div>
                    <div>
                        <label for="newProductCategory" class="block">Danh mục (Tùy chọn)</label>
                        <select x-model="newProductCategoryId" id="newProductCategory" class="w-full rounded-lg mt-1">
                            <option value="">Không chọn</option>
                            <template x-for="category in categories" :key="category.id">
                                <option :value="category.id" x-text="category.name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label for="newProductSupplier" class="block">Nhà cung cấp (Tùy chọn)</label>
                        <select x-model="newProductSupplierId" id="newProductSupplier" class="w-full rounded-lg mt-1">
                            <option value="">Không chọn</option>
                            <template x-for="supplier in suppliers" :key="supplier.id">
                                <option :value="supplier.id" x-text="supplier.name"></option>
                            </template>
                        </select>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-4">
                    <button type="button" @click="showCreateProductModal = false"
                        class="py-2 px-4 bg-gray-300 rounded-lg">Hủy</button>
                    <button type="button" @click="saveNewProduct()"
                        class="py-2 px-4 bg-blue-600 text-white rounded-lg">Lưu sản phẩm</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function purchaseOrderForm() {
            return {
                items: [{ product_id: '', quantity: 1, price: 0 }],
                products: @json($products),
                categories: @json($categories),
                suppliers: @json($suppliers),

                showCreateProductModal: false,
                newProductName: '',
                newProductSku: '',
                newProductCategoryId: '',
                newProductSupplierId: '',
                newProductErrors: {},
                activeItemIndex: 0,

                init() {
                    this.$nextTick(() => this.updateProductSelectors());
                },
                // Cập nhật lại danh sách <option> cho tất cả các ô <select>
                updateProductSelectors() {
                    document.querySelectorAll('.product-selector').forEach((select, index) => {
                        const currentItem = this.items[index];
                        const selectedValue = currentItem ? currentItem.product_id : '';

                        select.innerHTML = '<option value="">Chọn sản phẩm</option>';
                        this.products.forEach(product => {
                            const option = new Option(`${product.name} (${product.sku})`, product.id);
                            select.add(option);
                        });
                        select.value = selectedValue;
                    });
                },
                addItem() {
                    this.items.push({ product_id: '', quantity: 1, price: 0 });
                    this.$nextTick(() => {
                        this.updateProductSelectors();
                    });
                },
                removeItem(index) {
                    if (this.items.length > 1) this.items.splice(index, 1);
                },

                // Logic cho modal
                openCreateProductModal(index) {
                    this.activeItemIndex = index;
                    this.newProductName = '';
                    this.newProductSku = '';
                    this.newProductCategoryId = '';
                    this.newProductSupplierId = '';
                    this.newProductErrors = {};
                    this.showCreateProductModal = true;
                },
                async saveNewProduct() {
                    this.newProductErrors = {};
                    const response = await fetch('/api/products/quick-store', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            name: this.newProductName,
                            sku: this.newProductSku,
                            category_id: this.newProductCategoryId,
                            supplier_id: this.newProductSupplierId
                        })
                    });

                    if (response.ok) {
                        const newProduct = await response.json();
                        this.products.push(newProduct); // Thêm sản phẩm mới vào danh sách JS
                        this.updateProductSelectors(); // Cập nhật lại tất cả các ô <select>

                        // Tự động chọn sản phẩm vừa tạo cho dòng tương ứng
                        this.items[this.activeItemIndex].product_id = newProduct.id;

                        this.showCreateProductModal = false;
                    } else if (response.status === 422) { // Lỗi validation
                        const result = await response.json();
                        this.newProductErrors = {
                            name: result.errors.name ? result.errors.name[0] : null,
                            sku: result.errors.sku ? result.errors.sku[0] : null,
                        };
                    } else {
                        alert('Đã có lỗi xảy ra, không thể tạo sản phẩm.');
                    }
                },

                // Các hàm tính toán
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
