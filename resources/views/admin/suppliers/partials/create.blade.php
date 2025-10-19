<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Tạo Nhà Cung Cấp Mới</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                <form action="{{ route('admin.suppliers.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Tên Nhà Cung Cấp (*)</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" class="mt-1 block w-full rounded-lg" required>
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="contact_person" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Người Liên Hệ</label>
                            <input type="text" name="contact_person" id="contact_person" value="{{ old('contact_person') }}" class="mt-1 block w-full rounded-lg">
                        </div>
                        <div>
                            <label for="email" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="mt-1 block w-full rounded-lg">
                            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="phone" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Điện thoại</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="mt-1 block w-full rounded-lg">
                        </div>
                    </div>
                    <div class="flex justify-end mt-6 gap-4">
                        <a href="{{ route('admin.suppliers.index') }}" class="py-2 px-4 bg-gray-600 text-white font-bold rounded-lg">Hủy</a>
                        <button type="submit" class="py-2 px-4 bg-blue-600 text-white font-bold rounded-lg">Lưu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
