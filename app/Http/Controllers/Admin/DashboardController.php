<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Supplier;
// use App\Models\InventoryMovement;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Lấy sản phẩm có số lượng thấp hơn mức tồn kho tối thiểu
        $lowStockProducts = Product::where('quantity', '<', DB::raw('min_stock'))
            ->where('min_stock', '>', 0)
            ->orderBy('quantity', 'asc')
            ->get();

        // Lấy 10 lịch sử nhập/xuất gần nhất
        $recentMovements = []; // Tạm thời để trống nếu chưa có model InventoryMovement

        $supplierCount = Supplier::count();

        $totalValue = Product::sum(DB::raw('quantity * price_buy'));

        // $recentMovements = InventoryMovement::with('product') // Lấy cả thông tin sản phẩm
        //     ->latest() // Sắp xếp theo ngày tạo mới nhất
        //     ->take(10) // Giới hạn 10 dòng
        //     ->get();

        $productCount = Product::count();

        // Truyền cả 2 biến sang view
        return view('admin.dashboard', compact(
            'lowStockProducts',
            'recentMovements',
            'supplierCount',
            'productCount',
            'totalValue'
        ));
    }
}
