<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Hiển thị danh sách với tìm kiếm và phân trang
    public function index(Request $request)
    {
        $query = Supplier::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        $suppliers = $query->latest()->paginate(10);
        return view('admin.suppliers.index', compact('suppliers'));
    }

    // Hiển thị form tạo mới
    public function create()
    {
        return view('admin.suppliers.partials.create');
    }

    // Lưu nhà cung cấp mới
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255', //
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:suppliers,email', // [cite: 13, 27]
            'phone' => 'nullable|string|max:20',
        ]);

        Supplier::create($validated);

        return redirect()->route('admin.suppliers.index')->with('success', 'Tạo nhà cung cấp thành công!');
    }

    // Hiển thị form chỉnh sửa
    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.partials.edit', compact('supplier'));
    }

    // Cập nhật nhà cung cấp
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:suppliers,email,' . $supplier->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $supplier->update($validated);

        return redirect()->route('admin.suppliers.index')->with('success', 'Cập nhật nhà cung cấp thành công!');
    }

    // Xóa mềm nhà cung cấp
    public function destroy(Supplier $supplier)
    {
        $supplier->delete(); // Soft delete
        return redirect()->route('admin.suppliers.index')->with('success', 'Xóa nhà cung cấp thành công!');
    }
}
