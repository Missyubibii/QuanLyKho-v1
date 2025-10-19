<x-app-layout>
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
        <!-- Tiêu đề trang -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Danh sách sản phẩm</h1>
            </div>
        </div>

        <!-- Ô tìm kiếm và lọc -->
        <div class="mb-6">
            <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <form method="GET" class="flex-grow flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" placeholder="Tìm theo tên/SKU..." value="{{ request('search') }}" class="form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                    <select name="category_id" class="form-select rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Lọc</button>
                </form>
                @can('create', App\Models\Product::class)
                    <button
                        class="flex items-center gap-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v16h16V4H4zM4 10h16" />
                        </svg>
                        Export
                    </button>
                    <a href="{{ route('admin.products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Tạo mới
                    </a>
                @endcan
            </div>
        </div>


        <!-- Bảng sản phẩm -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Sản phẩm</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Danh mục</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Nhà cung cấp</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Giá bán</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Trạng thái</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-200">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($products as $product)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-6 py-4 flex items-center gap-3">
                                @if($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                                        class="w-10 h-10 rounded-md object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-md bg-gray-200 dark:bg-gray-600"></div>
                                @endif
                                <div>
                                    <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $product->name }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $product->sku }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $product->category }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $product->supplier->name ?? '—' }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-indigo-600 dark:text-indigo-400">
                                {{ number_format($product->price_sell, 0, ',', '.') }} đ
                            </td>
                            <td class="px-6 py-4">
                                @if($product->status === 'in_stock')
                                    <span
                                        class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300">Còn
                                        hàng</span>
                                @elseif($product->status === 'out_of_stock')
                                    <span
                                        class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300">Hết
                                        hàng</span>
                                @elseif($product->status === 'maintenance')
                                    <span
                                        class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300">Bảo
                                        trì</span>
                                @else
                                    <span
                                        class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300">Hỏng</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-3">
                                <a href="{{ route('admin.products.show', $product) }}"
                                    class="text-gray-500 hover:text-indigo-600 dark:text-gray-300">Xem</a>
                                <a href="{{ route('admin.products.edit', $product) }}"
                                    class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Sửa</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400"
                                        onclick="return confirm('Xóa sản phẩm này?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Không có sản phẩm
                                nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Phân trang -->
        <div class="mt-6">{{ $products->links() }}</div>
    </div>
</x-app-layout>
