<x-app-layout>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
        <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-gray-100">Cập nhật danh mục</h2>

        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <div>
                    <label for="name" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Tên Danh mục
                        (*)</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}"
                        class="mt-1 block w-full rounded-lg" required>
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="description" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Mô
                        tả</label>
                    <textarea name="description" id="description" rows="4"
                        class="mt-1 block w-full rounded-lg">{{ old('description', $category->description) }}</textarea>
                </div>
            </div>
            <div class="flex justify-end mt-6 gap-4">
                <a href="{{ route('admin.categories.index') }}"
                    class="py-2 px-4 bg-gray-600 text-white font-bold rounded-lg">Hủy</a>
                <button type="submit" class="py-2 px-4 bg-yellow-500 text-white font-bold rounded-lg">Cập nhật</button>
            </div>
        </form>
    </div>
</x-app-layout>
