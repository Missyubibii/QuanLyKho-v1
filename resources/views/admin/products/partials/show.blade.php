<x-app-layout>
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
        {{-- ĐỒNG BỘ HÓA: Cấu trúc lại header với nút hành động bên phải --}}
        <div class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-6 pb-4 border-b border-gray-200 dark:border-gray-700">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Chi tiết sản phẩm: {{ $product->name }}</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">SKU: {{ $product->sku }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.products.edit', $product) }}"
                    class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">Chỉnh sửa</a>
                <a href="{{ route('admin.products.index') }}"
                    class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500">
                    Quay lại
                </a>
            </div>
        </div>

        {{-- ĐỒNG BỘ HÓA: Chuyển đổi thông tin thành các thẻ (card) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
            <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                <h3 class="font-semibold text-gray-600 dark:text-gray-300">Tồn kho</h3>
                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $product->quantity }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Tối thiểu: {{ $product->min_stock }}</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                <h3 class="font-semibold text-gray-600 dark:text-gray-300">Giá mua</h3>
                <p class="text-lg text-gray-900 dark:text-gray-100">{{ number_format($product->price_buy, 0, ',', '.') }} đ</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                <h3 class="font-semibold text-gray-600 dark:text-gray-300">Giá bán</h3>
                <p class="text-lg text-gray-900 dark:text-gray-100">{{ number_format($product->price_sell, 0, ',', '.') }} đ</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                <h3 class="font-semibold text-gray-600 dark:text-gray-300">Danh mục</h3>
                <p class="text-lg text-gray-900 dark:text-gray-100">{{ $product->category ?? 'N/A' }}</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                <h3 class="font-semibold text-gray-600 dark:text-gray-300">Nhà cung cấp</h3>
                <p class="text-lg text-gray-900 dark:text-gray-100">{{ $product->supplier?->name ?? 'N/A' }}</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg md:col-span-2 lg:col-span-1">
                <h3 class="font-semibold text-gray-600 dark:text-gray-300">Ảnh sản phẩm</h3>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="mt-2 h-32 w-full object-cover rounded-lg">
                @else
                    <p class="text-sm text-gray-500 dark:text-gray-400">Chưa có ảnh</p>
                @endif
            </div>
        </div>

        {{-- ĐỒNG BỘ HÓA: Thêm đường kẻ phân tách và tiêu đề cho section lịch sử --}}
        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Lịch sử Tồn kho</h3>
            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Ngày</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Loại</th>
                            <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-200">Số lượng</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Lý do</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($product->inventoryMovements()->latest()->limit(10)->get() as $movement)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4">
                                    @if($movement->type === 'in')
                                        <span
                                            class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300">Nhập
                                            kho</span>
                                    @else
                                        <span
                                            class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300">Xuất
                                            kho</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right font-semibold text-gray-900 dark:text-gray-100">
                                    @if($movement->type === 'in')
                                        <span class="text-green-600">+</span>
                                    @else
                                        <span class="text-red-600">-</span>
                                    @endif
                                    {{ $movement->quantity }}
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $movement->reason }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                    Chưa có lịch sử cho sản phẩm này.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- Thêm link xem tất cả lịch sử nếu cần --}}
            <div class="mt-4 text-right">
                <a href="{{ route('admin.inventory-movements.index', ['product_id' => $product->id]) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 text-sm">
                    Xem tất cả lịch sử →
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
