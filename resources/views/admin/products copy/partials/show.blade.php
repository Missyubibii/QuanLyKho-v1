<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Chi tiết sản phẩm: {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-50 dark:bg-gray-900/50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Thông tin chung</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <div><strong class="text-gray-500">SKU:</strong> <span class="text-gray-900 dark:text-white">{{ $product->sku }}</span></div>
                    <div><strong class="text-gray-500">Tồn kho:</strong> <span class="font-bold text-lg text-blue-600">{{ $product->quantity }}</span> (Tối thiểu: {{ $product->min_stock }})</div>
                    <div><strong class="text-gray-500">Giá mua:</strong> <span class="text-gray-900 dark:text-white">{{ number_format($product->price_buy) }} đ</span></div>
                    <div><strong class="text-gray-500">Giá bán:</strong> <span class="text-gray-900 dark:text-white">{{ number_format($product->price_sell) }} đ</span></div>
                    <div><strong class="text-gray-500">Danh mục:</strong> <span class="text-gray-900 dark:text-white">{{ $product->category?->name ?? 'N/A' }}</span></div>
                    <div><strong class="text-gray-500">Nhà cung cấp:</strong> <span class="text-gray-900 dark:text-white">{{ $product->supplier?->name ?? 'N/A' }}</span></div>
                    @if($product->image)
                        <div class="col-span-1 md:col-span-2"><strong class="text-gray-500">Ảnh sản phẩm:</strong><br><img src="{{ asset('storage/' . $product->image) }}" class="mt-2 h-40 rounded-lg"></div>
                    @endif
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Lịch sử Kho</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700/50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Ngày</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Loại</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Số lượng</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Lý do</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($product->inventoryMovements as $movement)
                                <tr>
                                    <td class="px-4 py-3">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3"><span class="px-2.5 inline-flex text-xs leading-5 font-semibold rounded-full {{ $movement->type === 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $movement->type }}</span></td>
                                    <td class="px-4 py-3 font-medium {{ $movement->type === 'in' ? 'text-green-600' : 'text-red-600' }}">{{ $movement->quantity }}</td>
                                    <td class="px-4 py-3">{{ $movement->reason }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-4 text-gray-500">Chưa có lịch sử kho.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-end gap-4">
                <a href="{{ route('admin.products.index') }}" class="py-2 px-4 bg-gray-600 hover:bg-gray-700 text-white font-bold rounded-lg">Quay lại danh sách</a>
                <a href="{{ route('admin.products.edit', $product) }}" class="py-2 px-4 bg-yellow-500 hover:bg-yellow-600 text-white font-bold rounded-lg">Chỉnh sửa</a>
            </div>

        </div>
    </div>
</x-app-layout>
