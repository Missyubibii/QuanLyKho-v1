{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Quản lý Nhà Cung Cấp
        </h2>
    </x-slot>

    <div class="py-10 dark:bg-gray-900/50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden p-6">
                <div class="flex flex-col md:flex-row justify-between items-center mb-6">
                    <form method="GET" class="flex-grow">
                        <input type="text" name="search" placeholder="Tìm theo tên/email..." value="{{ request('search') }}" class="form-input rounded-lg border-gray-300 dark:bg-gray-700">
                        <button type="submit" class="ml-2 bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg">Tìm</button>
                    </form>
                    <a href="{{ route('admin.suppliers.create') }}" class="mt-4 md:mt-0 bg-blue-600 text-white font-bold py-2 px-4 rounded-lg">Thêm Mới</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tên</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Điện thoại</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Hành động</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200">
                            @forelse($suppliers as $supplier)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 dark:text-white">{{ $supplier->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $supplier->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $supplier->phone }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="text-indigo-600 hover:text-indigo-900">Sửa</a>
                                        <form action="{{ route('admin.suppliers.destroy', $supplier) }}" method="POST" class="inline ml-4" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">Không có nhà cung cấp nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-6">{{ $suppliers->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout> --}}

<x-app-layout>
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
        <!-- Tiêu đề trang -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Quản lý nhà cung cấp</h1>
            </div>
        </div>

        <!-- Ô tìm kiếm và lọc -->
        <div class="mb-6">
            <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <form method="GET" class="flex-grow flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" placeholder="Tìm theo tên" value="{{ request('search') }}" class="form-input rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                    {{-- <select name="category_id" class="form-select rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Lọc</button> --}}
                </form>
                {{-- @can('create', App\Models\Product::class) --}}
                    <a href="{{ route('admin.suppliers.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Tạo mới
                    </a>
                {{-- @endcan --}}
            </div>
        </div>


        <!-- Bảng sản phẩm -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Tên</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Email</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Điện thoại </th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-200">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($suppliers as $supplier)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-6 py-4 flex items-center gap-3">{{ $supplier->name }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $supplier->email }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $supplier->phone }}</td>
                            <td class="px-6 py-4 text-right space-x-3">
                                <a href="{{ route('admin.suppliers.edit', $supplier) }}"
                                    class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Sửa</a>
                                <form action="{{ route('admin.suppliers.destroy', $supplier) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400"
                                        onclick="return confirm('Xóa nhà cung cấp này?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Không có nhà cung cấp nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Phân trang -->
        <div class="mt-6">{{ $suppliers->links() }}</div>
    </div>
</x-app-layout>
