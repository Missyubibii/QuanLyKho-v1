<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tạo Sản phẩm mới
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-50 dark:bg-gray-900/50">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tên sản phẩm</label>
                            <input type="text" name="name" id="name" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm dark:bg-gray-700 dark:text-white" required>
                        </div>
                        <div>
                            <label for="sku" class="block text-sm font-medium text-gray-700 dark:text-gray-300">SKU</label>
                            <input type="text" name="sku" id="sku" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm dark:bg-gray-700 dark:text-white" required>
                        </div>
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Số lượng ban đầu</label>
                            <input type="number" name="quantity" id="quantity" value="0" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm dark:bg-gray-700 dark:text-white" required>
                        </div>
                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Danh mục</label>
                            <select name="category_id" id="category_id" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm dark:bg-gray-700 dark:text-white">
                                <option value="">Chọn danh mục</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        </div>

                    <div class="mt-6 flex justify-end gap-4">
                        <a href="{{ route('admin.products.index') }}" class="py-2 px-4 bg-gray-600 hover:bg-gray-700 text-white font-bold rounded-lg">Hủy</a>
                        <button type="submit" class="py-2 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg">Lưu sản phẩm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
