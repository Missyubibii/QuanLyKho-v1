{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Quản lý Danh mục
        </h2>
    </x-slot>

    <div class="py-20">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                <div class="flex flex-col md:flex-row justify-between items-center mb-6">
                    <form method="GET" class="flex-grow">
                        <input type="text" name="search" placeholder="Tìm theo tên..." value="{{ request('search') }}" class="form-input rounded-lg border-gray-300 dark:bg-gray-700">
                        <button type="submit" class="ml-2 bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg">Tìm</button>
                    </form>
                    <a href="{{ route('admin.categories.create') }}" class="mt-4 md:mt-0 bg-blue-600 text-white font-bold py-2 px-4 rounded-lg">Thêm Mới</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tên</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mô tả</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Hành động</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200">
                            @forelse($categories as $category)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 dark:text-white">{{ $category->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ Str::limit($category->description, 50) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-indigo-600 hover:text-indigo-900">Sửa</a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline ml-4" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-6 py-4 text-center text-gray-500">Không có danh mục nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-6">{{ $categories->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout> --}}


<x-app-layout>
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
        <!-- Tiêu đề trang -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Quản lý danh mục</h1>
            </div>
        </div>

        <!-- Ô tìm kiếm và lọc -->
        <div class="mb-6">
            <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <form method="GET" class="flex-grow">
                    <input type="text" name="search" placeholder="Tìm theo tên..." value="{{ request('search') }}" class="form-input rounded-lg border-gray-300 dark:bg-gray-700">
                    <button type="submit" class="ml-2 bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg">Tìm</button>
                </form>
                    <a href="{{ route('admin.categories.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Tạo mới
                    </a>
            </div>
        </div>


        <!-- Bảng sản phẩm -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Tên</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Mô Tả</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-200">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($categories as $category)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            {{-- <td class="px-6 py-4 flex items-center gap-3">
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
                            </td> --}}
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 dark:text-white">{{ $category->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ Str::limit($category->description, 50) }}</td>
                            <td class="px-6 py-4 space-x-3">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                    class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Sửa</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline">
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
        <div class="mt-6">{{ $categories->links() }}</div>
    </div>
</x-app-layout>
