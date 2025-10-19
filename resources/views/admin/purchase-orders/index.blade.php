<x-app-layout>
    <div x-data="{
            showModal: false,
            action: '',
            url: '',
            modalTitle: '',
            modalMessage: ''
         }" class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Quản lý Phiếu Nhập Kho</h1>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300 rounded-lg">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <div class="mb-6">
            <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <form method="GET" class="flex-grow flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" placeholder="Tìm mã phiếu/nhà cung cấp..."
                        value="{{ request('search') }}"
                        class="form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                    <select name="status"
                        class="form-select rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending" @selected(request('status') == 'pending')">Chờ xử lý</option>
                        <option value="completed" @selected(request('status') == 'completed')">Hoàn thành</option>
                        <option value="cancelled" @selected(request('status') == 'cancelled')">Đã hủy</option>
                    </select>
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Lọc</button>
                </form>
                @can('create', App\Models\PurchaseOrder::class)
                    <a href="{{ route('admin.purchase-orders.create') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Tạo mới
                    </a>
                @endcan
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Mã phiếu</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Nhà cung cấp</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Ngày đặt</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Trạng thái</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-200">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($purchaseOrders as $purchaseOrder)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">PO-{{ $purchaseOrder->id }}
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $purchaseOrder->supplier->name }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $purchaseOrder->order_date }}</td>
                            <td class="px-6 py-4">
                                @if($purchaseOrder->status === 'completed')
                                    <span
                                        class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300">Hoàn thành</span>
                                @elseif($purchaseOrder->status === 'pending')
                                    <span
                                        class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300">Chờ xử lý</span>
                                @else
                                    <span
                                        class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300">Đã hủy</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-3">
                                @can('view', $purchaseOrder)
                                    <a href="{{ route('admin.purchase-orders.show', $purchaseOrder) }}"
                                        class="text-gray-500 hover:text-indigo-600 dark:text-gray-300">Xem</a>
                                @endcan
                                @if ($purchaseOrder->status === 'pending')
                                    @can('update', $purchaseOrder)
                                        <a href="{{ route('admin.purchase-orders.edit', $purchaseOrder) }}"
                                            class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Sửa</a>
                                    @endcan
                                    @can('receive', $purchaseOrder)
                                        <button
                                            @click="showModal = true; action = 'POST'; url = '{{ route('admin.purchase-orders.receive', $purchaseOrder) }}'; modalTitle = 'Xác nhận nhập kho'; modalMessage = 'Bạn có chắc chắn muốn NHẬP KHO cho phiếu PO-{{ $purchaseOrder->id }} không?'"
                                            class="text-green-600 hover:text-green-800 dark:text-green-400">Nhập kho</button>
                                    @endcan
                                @endif
                                @if ($purchaseOrder->status !== 'completed')
                                    @can('delete', $purchaseOrder)
                                        <button
                                            @click="showModal = true; action = 'DELETE'; url = '{{ route('admin.purchase-orders.destroy', $purchaseOrder) }}'; modalTitle = 'Xác nhận hủy phiếu'; modalMessage = 'Bạn có chắc chắn muốn HỦY phiếu PO-{{ $purchaseOrder->id }} không?'"
                                            class="text-red-600 hover:text-red-800 dark:text-red-400">Hủy</button>
                                    @endcan
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Không có phiếu nhập kho nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $purchaseOrders->links() }}</div>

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
