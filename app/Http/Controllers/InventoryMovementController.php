<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryMovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Bắt đầu query từ model InventoryMovement, tải sẵn quan hệ 'product'
        // để tránh truy vấn N+1 và sắp xếp theo ngày mới nhất.
        $query = InventoryMovement::with('product')->latest();

        // Lọc theo sản phẩm
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Lọc theo loại movement (nhập/xuất)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Lọc theo khoảng ngày
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Phân trang và giữ lại các tham số lọc trên URL
        $movements = $query->paginate(20)->withQueryString();

        // Lấy danh sách tất cả sản phẩm để điền vào bộ lọc
        $products = Product::orderBy('name')->get();

        return view('admin.inventory-movements.index', compact('movements', 'products'));
    }
}
