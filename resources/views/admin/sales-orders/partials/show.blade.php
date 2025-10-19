<x-app-layout>
    {{--
        ĐỒNG BỘ HÓA: Cập nhật x-data để quản lý trạng thái modal và nội dung động.
        Thêm modalTitle và modalMessage.
    --}}
    <div x-data="{
            showModal: false,
            action: '',
            url: '',
            modalTitle: '',
            modalMessage: ''
         }" class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
        <div
            class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-6 pb-4 border-b border-gray-200 dark:border-gray-700">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Chi tiết Phiếu Xuất Kho
                    #SO-{{ $salesOrder->id }}</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Ngày tạo:
                    {{ $salesOrder->created_at->format('d/m/Y') }}</p>
            </div>
            <div class="flex items-center gap-2">
                @if ($salesOrder->status === 'pending')
                    @can('update', $salesOrder)
                        <a href="{{ route('admin.sales-orders.edit', $salesOrder) }}"
                            class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">Sửa</a>
                    @endcan
                    @can('ship', $salesOrder)
                        {{--
                            ĐỒNG BỘ HÓA: Cập nhật @click để đặt nội dung modal động cho hành động "Xuất kho".
                        --}}
                        <button
                            @click="showModal = true; action = 'POST'; url = '{{ route('admin.sales-orders.ship', $salesOrder) }}'; modalTitle = 'Xác nhận xuất kho'; modalMessage = 'Bạn có chắc chắn muốn XUẤT KHO cho phiếu SO-{{ $salesOrder->id }} không?'"
                            class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">Xuất kho</button>
                    @endcan
                @endif
                @if ($salesOrder->status !== 'shipped')
                    @can('delete', $salesOrder)
                        {{--
                            ĐỒNG BỘ HÓA: Cập nhật @click để đặt nội dung modal động cho hành động "Hủy phiếu".
                        --}}
                        <button
                            @click="showModal = true; action = 'DELETE'; url = '{{ route('admin.sales-orders.destroy', $salesOrder) }}'; modalTitle = 'Xác nhận hủy phiếu'; modalMessage = 'Bạn có chắc chắn muốn HỦY phiếu SO-{{ $salesOrder->id }} không?'"
                            class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Hủy phiếu</button>
                    @endcan
                @endif
                <a href="{{ route('admin.sales-orders.index') }}"
                    class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500">
                    Quay lại
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                <h3 class="font-semibold text-gray-600 dark:text-gray-300">Khách hàng</h3>
                <p class="text-lg text-gray-900 dark:text-gray-100">{{ $salesOrder->customer->name }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $salesOrder->customer->email }}</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                <h3 class="font-semibold text-gray-600 dark:text-gray-300">Ngày xuất</h3>
                <p class="text-lg text-gray-900 dark:text-gray-100">
                    {{ \Carbon\Carbon::parse($salesOrder->order_date)->format('d/m/Y') }}</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                <h3 class="font-semibold text-gray-600 dark:text-gray-300">Trạng thái</h3>
                @if($salesOrder->status === 'shipped')
                    <span
                        class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">Đã
                        xuất kho</span>
                @elseif($salesOrder->status === 'pending')
                    <span
                        class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">Chờ
                        xử lý</span>
                @else
                    <span
                        class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300">Đã
                        hủy</span>
                @endif
            </div>
        </div>

        <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Danh sách sản phẩm</h3>
            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Sản phẩm</th>
                            <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-200">Số lượng
                            </th>
                            <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-200">Đơn giá</th>
                            <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-200">Thành tiền
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @php $total = 0; @endphp
                        @foreach ($salesOrder->items as $item)
                            @php $subtotal = $item->quantity * $item->price;
                            $total += $subtotal; @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $item->product->name }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">SKU: {{ $item->product->sku }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right text-gray-600 dark:text-gray-300">{{ $item->quantity }}</td>
                                <td class="px-6 py-4 text-right text-gray-600 dark:text-gray-300">
                                    {{ number_format($item->price, 0, ',', '.') }} đ</td>
                                <td class="px-6 py-4 text-right font-semibold text-indigo-600 dark:text-indigo-400">
                                    {{ number_format($subtotal, 0, ',', '.') }} đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <td colspan="3" class="px-6 py-3 text-right font-bold text-gray-700 dark:text-gray-200">Tổng
                                cộng</td>
                            <td class="px-6 py-3 text-right font-bold text-xl text-gray-900 dark:text-gray-100">
                                {{ number_format($total, 0, ',', '.') }} đ</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div x-show="showModal"
            x-cloak
            @keydown.escape.window="showModal = false"
            class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50"
            style="display: none;">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
                <div class="mt-3 text-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100" x-text="modalTitle"></h3>
                    <div class="mt-2 px-7 py-3">
                        <p class="text-sm text-gray-500 dark:text-gray-400" x-text="modalMessage"></p>
                    </div>
                    <div class="items-center px-4 py-3">
                        <button @click="showModal = false"
                            class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 text-base font-medium rounded-lg shadow-sm hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-300 mr-2">
                            Hủy
                        </button>
                        <form :action="url" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="_method" :value="action">
                            <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-lg shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                                Xác nhận
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
