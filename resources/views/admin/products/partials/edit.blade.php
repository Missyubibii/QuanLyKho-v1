<x-app-layout>
    <div x-data="{
            showModal: false,
            url: '',
            modalTitle: '',
            modalMessage: '',
            isSubmittingForm: false, // Cờ để phân biệt hành động
            imagePreview: null,
            hasUnsavedChanges: false,
            previewImage(event) {
                const file = event.target.files[0];
                if (file) {
                    this.imagePreview = URL.createObjectURL(file);
                } else {
                    this.imagePreview = null;
                }
            }
         }" class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Chỉnh sửa sản phẩm: {{ $product->name }}
            </h1>
            <a href="{{ route('admin.products.index') }}"
                class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500">
                Quay lại
            </a>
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
        <form id="product-edit-form" action="{{ route('admin.products.update', $product) }}" method="POST"
            enctype="multipart/form-data" @submit="hasUnsavedChanges = false" @input="hasUnsavedChanges = true">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tên sản
                        phẩm</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}"
                        class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600"
                        required>
                </div>
                <div>
                    <label for="sku" class="block text-sm font-medium text-gray-700 dark:text-gray-300">SKU</label>
                    <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}"
                        class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600"
                        required>
                </div>
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Danh mục
                        sản phẩm</label>
                    <select name="category_id" id="category_id"
                        class="mt-1 block w-full form-select rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        <option value="">Chọn danh mục</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>
                                {{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="supplier_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nhà cung
                        cấp</label>
                    <select name="supplier_id" id="supplier_id"
                        class="mt-1 block w-full form-select rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        <option value="">Chọn nhà cung cấp</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(old('supplier_id', $product->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="price_buy" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Giá
                        mua</label>
                    <input type="number" name="price_buy" id="price_buy"
                        value="{{ old('price_buy', $product->price_buy) }}" step="1000"
                        class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600"
                        required>
                </div>
                <div>
                    <label for="price_sell" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Giá
                        bán</label>
                    <input type="number" name="price_sell" id="price_sell"
                        value="{{ old('price_sell', $product->price_sell) }}" step="1000"
                        class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600"
                        required>
                </div>
                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Số lượng
                        tồn kho</label>
                    <input type="number" id="quantity" value="{{ $product->quantity }}"
                        class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600 bg-gray-100 dark:bg-gray-900 cursor-not-allowed"
                        readonly>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Số lượng chỉ thay đổi qua phiếu Nhập/Xuất
                        kho.</p>
                </div>
                <div>
                    <label for="min_stock" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tồn kho
                        tối thiểu</label>
                    <input type="number" name="min_stock" id="min_stock"
                        value="{{ old('min_stock', $product->min_stock) }}"
                        class="mt-1 block w-full form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                </div>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Ảnh sản phẩm</h3>
                <div class="flex items-center space-x-6">
                    <div class="shrink-0">
                        <img class="h-32 w-32 object-cover rounded-lg"
                            :src="imagePreview ? imagePreview : '{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/150' }}'"
                            alt="Ảnh sản phẩm">
                    </div>
                    <label class="block">
                        <span class="sr-only">Chọn ảnh sản phẩm</span>
                        <input type="file" name="image" accept="image/*" @change="previewImage($event)" class="block w-full text-sm text-gray-500 dark:text-gray-300
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-full file:border-0
                                file:text-sm file:font-semibold
                                file:bg-indigo-50 file:text-indigo-700
                                hover:file:bg-indigo-100
                                dark:file:bg-indigo-900 dark:file:text-indigo-300" />
                    </label>
                </div>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Chọn ảnh mới để thay thế. Định dạng JPG, PNG,
                    GIF. Tối đa 2MB.</p>
            </div>

            <div class="flex justify-between items-center pt-6 mt-6 border-t border-gray-200 dark:border-gray-700">
                <div>
                    <button type="button"
                        @click="showModal = true; url = '{{ route('admin.products.index') }}'; modalTitle = 'Xác nhận rời đi'; modalMessage = 'Bạn có thay đổi chưa lưu. Bạn có chắc chắn muốn hủy và quay lại danh sách không?'; isSubmittingForm = false;"
                        class="px-6 py-2 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500">
                        Hủy
                    </button>
                </div>
                <button type="button"
                    @click="showModal = true; modalTitle = 'Xác nhận cập nhật'; modalMessage = 'Bạn có chắc chắn muốn cập nhật sản phẩm này không?'; isSubmittingForm = true;"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Cập nhật sản phẩm</button>
            </div>
        </form>

        {{-- MODAL ĐỘNG ĐỂ XỬ LÝ CẢ HAI HÀNH ĐỘNG --}}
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
                        <template x-if="isSubmittingForm">
                            <button type="submit" form="product-edit-form"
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
</x-app-layout>
