<x-app-layout>
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Lịch sử Tồn kho</h1>
            </div>
        </div>

        {{-- Bộ lọc và tìm kiếm --}}
        <div class="mb-6">
            <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <form method="GET" class="flex-grow flex flex-col sm:flex-row gap-3">
                    <select name="product_id"
                        class="form-select rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        <option value="">Tất cả sản phẩm</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" @selected(request('product_id') == $product->id)>{{ $product->name }}</option>
                        @endforeach
                    </select>
                    <select name="type"
                        class="form-select rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        <option value="">Tất cả loại</option>
                        <option value="in" @selected(request('type') == 'in')">Nhập kho</option>
                        <option value="out" @selected(request('type') == 'out')">Xuất kho</option>
                    </select>
                    <input type="date" name="date_from" placeholder="Từ ngày"
                        value="{{ request('date_from') }}"
                        class="form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                    <input type="date" name="date_to" placeholder="Đến ngày"
                        value="{{ request('date_to') }}"
                        class="form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Lọc</button>
                </form>
            </div>
        </div>

        {{-- Bảng lịch sử --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Ngày</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Sản phẩm</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Loại</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-200">Số lượng</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Lý do</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($movements as $movement)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $movement->product->name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">SKU: {{ $movement->product->sku }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($movement->type === 'in')
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300">Nhập kho</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300">Xuất kho</span>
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
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Không có lịch sử nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $movements->links() }}</div>
    </div>
</x-app-layout>
