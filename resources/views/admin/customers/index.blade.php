<x-app-layout>
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Danh sách khách hàng</h1>
            </div>
        </div>

        <div class="mb-6">
            <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <form method="GET" class="flex-grow flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" placeholder="Tìm theo tên/email..." value="{{ request('search') }}"
                        class="form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Lọc</button>
                </form>
                <a href="{{ route('admin.customers.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Tạo mới
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Khách hàng</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Email</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Điện thoại</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-200">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($customers as $customer)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $customer->name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $customer->contact_person }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $customer->email ?? '—' }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $customer->phone ?? '—' }}</td>
                            <td class="px-6 py-4 text-right space-x-3">
                                <a href="{{ route('admin.customers.edit', $customer) }}"
                                    class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Sửa</a>
                                <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST"
                                    class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400"
                                        onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng này?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">Không có khách
                                hàng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $customers->links() }}</div>
    </div>
</x-app-layout>
