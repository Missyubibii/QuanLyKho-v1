<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Supplier;
use App\Models\Category;

class ReportController extends Controller
{
    /**
     * Hiển thị trang tổng quan báo cáo.
     */
    public function index(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subDays(30)->toDateString());
        $dateTo = $request->get('date_to', now()->toDateString());

        // --- Báo cáo 1: Tồn kho hiện tại ---
        $inventoryQuery = Product::with('supplier');

        // Lọc nâng cao cho báo cáo tồn kho
        if ($request->filled('supplier_id')) {
            $inventoryQuery->where('supplier_id', $request->supplier_id);
        }
        if ($request->filled('category_id')) {
            $inventoryQuery->where('category_id', $request->category_id);
        }
        if ($request->filled('price_from')) {
            $inventoryQuery->where('price_sell', '>=', $request->price_from);
        }
        if ($request->filled('price_to')) {
            $inventoryQuery->where('price_sell', '<=', $request->price_to);
        }

        $products = $inventoryQuery->orderBy('name')->get();

        // --- Báo cáo 2: Tổng hợp nhập/xuất theo khoảng thời gian ---
        $movementQuery = InventoryMovement::selectRaw(
            'product_id,
                SUM(CASE WHEN type = "in" THEN quantity ELSE 0 END) as total_in,
                SUM(CASE WHEN type = "out" THEN quantity ELSE 0 END) as total_out'
        )
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);

        // Lọc đa điều kiện cho báo cáo nhập/xuất
        if ($request->filled('reason')) {
            $movementQuery->where('reason', 'like', '%' . $request->reason . '%');
        }
        if ($request->filled('product_id')) {
            $movementQuery->where('product_id', $request->product_id);
        }

        $movementSummary = $movementQuery->groupBy('product_id')
            ->with('product')
            ->get();

        // Lấy dữ liệu cho các bộ lọc
        $suppliers = Supplier::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $allProducts = Product::orderBy('name')->get();

        return view('admin.reports.index', compact('products', 'movementSummary', 'suppliers', 'categories', 'allProducts', 'dateFrom', 'dateTo'));
    }

    /**
     * Xuất báo cáo tồn kho ra file CSV.
     */
    public function exportInventory()
    {
        $products = Product::with('supplier')->orderBy('name')->get();

        $filename = "bao-cao-ton-kho-" . now()->format('Y-m-d') . ".csv";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($products) {
            $file = fopen('php://output', 'w');

            // Add UTF-8 BOM to fix Excel encoding issues
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, ['Tên sản phẩm', 'SKU', 'Tồn kho', 'Tồn kho tối thiểu', 'Nhà cung cấp']);

            foreach ($products as $product) {
                fputcsv($file, [
                    $product->name,
                    $product->sku,
                    $product->quantity,
                    $product->min_stock,
                    $product->supplier?->name ?? 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Xuất báo cáo nhập/xuất ra file CSV.
     */
    public function exportMovements(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subDays(30)->toDateString());
        $dateTo = $request->get('date_to', now()->toDateString());

        $movements = InventoryMovement::with('product')
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->orderBy('created_at')
            ->get();

        $filename = "bao-cao-nhap-xuat-" . $dateFrom . "_den_" . $dateTo . ".csv";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($movements) {
            $file = fopen('php://output', 'w');

            // Add UTF-8 BOM
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, ['Ngày', 'Sản phẩm', 'Loại', 'Số lượng', 'Lý do']);

            foreach ($movements as $movement) {
                fputcsv($file, [
                    $movement->created_at->format('d/m/Y H:i'),
                    $movement->product->name,
                    $movement->type === 'in' ? 'Nhập kho' : 'Xuất kho',
                    $movement->quantity,
                    $movement->reason,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Lấy chi tiết lịch sử tồn kho của một sản phẩm cho modal.
     */
    public function getProductDetails(Product $product)
    {
        // Tải lại các movement kèm theo sản phẩm
        $product->load('inventoryMovements');

        // Chuyển đổi collection sang mảng và định dạng lại ngày tháng
        $data = $product->toArray();
        $data['inventoryMovements'] = $product->inventoryMovements->map(function ($movement) {
            $movement['created_at'] = $movement->created_at->toISOString(); // Chuyển sang ISO 8601
            return $movement;
        })->toArray();

        return response()->json($data);
    }
}
