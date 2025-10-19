<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Hiển thị danh sách khách hàng với tìm kiếm và phân trang.
     */
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        $customers = $query->latest()->paginate(10);
        return view('admin.customers.index', compact('customers'));
    }

    /**
     * Hiển thị form tạo mới khách hàng.
     */
    public function create()
    {
        return view('admin.customers.partials.create');
    }

    /**
     * Lưu khách hàng mới vào database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:customers,email',
            'phone' => 'nullable|string|max:20',
        ]);

        Customer::create($validated);

        return redirect()->route('admin.customers.index')->with('success', 'Tạo khách hàng thành công!');
    }

    /**
     * Hiển thị form chỉnh sửa khách hàng.
     */
    public function edit(Customer $customer)
    {
        return view('admin.customers.partials.edit', compact('customer'));
    }

    /**
     * Cập nhật thông tin khách hàng.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $customer->update($validated);

        return redirect()->route('admin.customers.index')->with('success', 'Cập nhật khách hàng thành công!');
    }

    /**
     * Xóa mềm khách hàng.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete(); // Thực hiện soft delete
        return redirect()->route('admin.customers.index')->with('success', 'Xóa khách hàng thành công!');
    }
}
