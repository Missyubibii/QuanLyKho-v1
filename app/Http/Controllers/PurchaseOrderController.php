<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Category;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PurchaseOrderController extends Controller
{

    /**
     * Hiển thị danh sách phiếu nhập kho.
     */
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with('supplier')->latest()->paginate(10);
        return view('admin.purchase-orders.index', compact('purchaseOrders'));
    }

    /**
     * Hiển thị form tạo mới.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();
        $categories = Category::all();
        return view('admin.purchase-orders.partials.create', compact('suppliers', 'products', 'categories'));
    }

    /**
     * Lưu phiếu nhập kho mới.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'order_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $po = PurchaseOrder::create([
                'supplier_id' => $validated['supplier_id'],
                'order_date' => $validated['order_date'],
            ]);
            $po->items()->createMany($validated['items']);
        });

        return redirect()->route('admin.purchase-orders.index')->with('success', 'Tạo phiếu nhập kho thành công!');
    }

    /**
     * Hiển thị chi tiết phiếu nhập kho.
     */
    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('supplier', 'items.product');
        return view('admin.purchase-orders.partials.show', compact('purchaseOrder'));
    }

    /**
     * Hiển thị form chỉnh sửa phiếu nhập kho.
     */
    /**
     * Hiển thị form chỉnh sửa phiếu nhập kho.
     */
    public function edit(PurchaseOrder $purchaseOrder)
    {
        // Kiểm tra trạng thái của phiếu nhập
        if ($purchaseOrder->status !== 'pending') {
            return redirect()->route('admin.purchase-orders.show', $purchaseOrder)->with('error', 'Không thể sửa phiếu đã hoàn thành hoặc đã hủy.');
        }

        $suppliers = Supplier::all();
        $products = Product::all();
        $categories = Category::all();
        $purchaseOrder->load('items');

        Log::info('PurchaseOrder Items:', $purchaseOrder->items->toArray());

        // Trả về view và truyền đầy đủ dữ liệu
        return view('admin.purchase-orders.partials.edit', compact('purchaseOrder', 'suppliers', 'products', 'categories'));
    }

    /**
     * Cập nhật thông tin phiếu nhập kho.
     */
    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'pending') {
            return back()->with('error', 'Không thể cập nhật phiếu đã hoàn thành hoặc đã hủy.');
        }

        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'order_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($purchaseOrder, $validated) {
            $purchaseOrder->update([
                'supplier_id' => $validated['supplier_id'],
                'order_date' => $validated['order_date'],
            ]);

            // Xóa các item cũ và thêm lại item mới để đảm bảo tính nhất quán
            $purchaseOrder->items()->delete();
            $purchaseOrder->items()->createMany($validated['items']);
        });

        return redirect()->route('admin.purchase-orders.show', $purchaseOrder)->with('success', 'Cập nhật phiếu nhập kho thành công!');
    }

    /**
     * Hủy phiếu nhập kho (thay đổi trạng thái thành 'cancelled').
     */
    public function destroy(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'pending') {
            return back()->with('error', 'Chỉ có thể hủy phiếu đang ở trạng thái chờ.');
        }

        $purchaseOrder->update(['status' => 'cancelled']);

        return redirect()->route('admin.purchase-orders.index')->with('success', 'Đã hủy phiếu nhập kho thành công!');
    }

    /**
     * Logic nhận hàng.
     */
    public function receive(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'pending') {
            return back()->with('error', 'Phiếu nhập kho này đã được xử lý.');
        }

        DB::transaction(function () use ($purchaseOrder) {
            foreach ($purchaseOrder->items as $item) {
                $item->product->increment('quantity', $item->quantity);
                InventoryMovement::create([
                    'product_id' => $item->product_id,
                    'type' => 'in',
                    'quantity' => $item->quantity,
                    'reason' => 'Nhập hàng từ PO-' . $purchaseOrder->id,
                ]);
            }
            $purchaseOrder->update(['status' => 'completed']);
        });

        return redirect()->route('admin.purchase-orders.show', $purchaseOrder)->with('success', 'Đã nhận hàng và cập nhật tồn kho!');
    }
}
