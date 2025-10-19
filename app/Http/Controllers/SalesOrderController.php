<?php

namespace App\Http\Controllers; // Thêm namespace Admin để tổ chức tốt hơn

use App\Http\Controllers\Controller;
use App\Models\SalesOrder;
use App\Models\Customer;
use App\Models\Product;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Log;
use Exception;

class SalesOrderController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        // Sử dụng 'sales_order' làm tên tham số cho authorizeResource
        $this->authorizeResource(SalesOrder::class, 'sales_order');
    }

    public function index(Request $request)
    {
        $query = SalesOrder::with('customer')->latest();

        if ($request->filled('search')) {
            $query->where('id', 'like', "%{$request->search}%")
                ->orWhereHas('customer', fn($q) => $q->where('name', 'like', "%{$request->search}%"));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $salesOrders = $query->paginate(10)->withQueryString();

        return view('admin.sales-orders.index', compact('salesOrders'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('quantity', '>', 0)->orderBy('name')->get();
        return view('admin.sales-orders.partials.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $salesOrder = SalesOrder::create([
                    'customer_id' => $validated['customer_id'],
                    'order_date' => $validated['order_date'],
                    'status' => 'pending',
                ]);

                foreach ($validated['items'] as $itemData) {
                    $product = Product::find($itemData['product_id']);
                    if ($product->quantity < $itemData['quantity']) {
                        throw new Exception("Không đủ số lượng tồn kho cho sản phẩm: " . $product->name);
                    }
                    $salesOrder->items()->create($itemData);
                }
            });
        } catch (Exception $e) {
            // Ghi log lỗi để dễ dàng debug sau này
            Log::error('Lỗi khi tạo phiếu xuất kho: ' . $e->getMessage());
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()->route('admin.sales-orders.index')->with('success', 'Phiếu xuất kho đã được tạo thành công!');
    }

    public function show(SalesOrder $salesOrder)
    {
        $salesOrder->load('customer', 'items.product');
        return view('admin.sales-orders.partials.show', compact('salesOrder'));
    }

    /**
     * SỬA LỖI: Chuẩn bị dữ liệu JSON trong Controller để tránh lỗi cú pháp trong View.
     */
    public function edit(SalesOrder $salesOrder)
    {
        if ($salesOrder->status !== 'pending') {
            return redirect()->route('admin.sales-orders.show', $salesOrder)
                ->with('error', 'Chỉ có thể sửa phiếu ở trạng thái "pending".');
        }

        // Load các relationship cần thiết
        $salesOrder->load(['items.product', 'customer']);
        $customers = Customer::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        // 1. Chuẩn bị dữ liệu cho các mục trong đơn hàng dưới dạng chuỗi JSON
        $itemsJson = $salesOrder->items->map(function ($item) {
            return [
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => (float) $item->price,
            ];
        })->toJson(); // Chuyển trực tiếp thành chuỗi JSON

        // 2. Chuẩn bị dữ liệu cho danh sách sản phẩm dưới dạng chuỗi JSON
        $productsJson = $products->map(function ($product) {
            return [
                'id'         => $product->id,
                'name'       => $product->name,
                'sku'        => $product->sku,
                'quantity'   => $product->quantity,
                'price_sell' => (float) $product->price_sell,
            ];
        })->toJson(); // Chuyển trực tiếp thành chuỗi JSON

        // 3. Truyền các biến đã được chuẩn bị sang view
        return view('admin.sales-orders.partials.edit', compact('salesOrder', 'customers', 'itemsJson', 'productsJson'));
    }

    public function update(Request $request, SalesOrder $salesOrder)
    {
        if ($salesOrder->status !== 'pending') {
            return back()->with('error', 'Chỉ có thể sửa phiếu ở trạng thái "pending".');
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($validated, $salesOrder) {
                // SỬA LỖI: Sử dụng dữ liệu từ mảng $validated đã được xác thực
                $salesOrder->update([
                    'customer_id' => $validated['customer_id'],
                    'order_date'  => $validated['order_date'],
                ]);

                // Xóa các item cũ và thêm lại item mới
                $salesOrder->items()->delete();
                foreach ($validated['items'] as $itemData) {
                    $product = Product::find($itemData['product_id']);
                    if ($product->quantity < $itemData['quantity']) {
                        throw new Exception("Không đủ số lượng tồn kho cho sản phẩm: " . $product->name);
                    }
                    $salesOrder->items()->create($itemData);
                }
            });
        } catch (Exception $e) {
            Log::error('Lỗi khi cập nhật phiếu xuất kho: ' . $e->getMessage());
            return back()->with('error', 'Lỗi cập nhật: ' . $e->getMessage())->withInput();
        }

        return redirect()->route('admin.sales-orders.index')->with('success', 'Phiếu xuất kho đã được cập nhật!');
    }

    public function destroy(SalesOrder $salesOrder)
    {
        if ($salesOrder->status === 'shipped') {
            return back()->with('error', 'Không thể hủy phiếu đã xuất kho.');
        }
        $salesOrder->update(['status' => 'cancelled']);
        return redirect()->route('admin.sales-orders.index')->with('success', 'Phiếu xuất kho đã được hủy!');
    }

    public function ship(SalesOrder $salesOrder)
    {
        if ($salesOrder->status !== 'pending') {
            return back()->with('error', 'Chỉ có thể xuất kho cho phiếu ở trạng thái "pending".');
        }

        try {
            DB::transaction(function () use ($salesOrder) {
                foreach ($salesOrder->items as $item) {
                    $product = Product::lockForUpdate()->find($item->product_id);
                    if ($product->quantity < $item->quantity) {
                        throw new Exception("Sản phẩm {$product->name} không đủ số lượng để xuất.");
                    }
                    $product->decrement('quantity', $item->quantity);
                    InventoryMovement::create([
                        'product_id' => $item->product_id,
                        'type' => 'out',
                        'quantity' => $item->quantity,
                        'reason' => "Xuất kho cho SO-{$salesOrder->id}",
                    ]);
                }
                $salesOrder->update(['status' => 'shipped']);
            });
        } catch (Exception $e) {
            Log::error('Lỗi khi xuất kho: ' . $e->getMessage());
            return back()->with('error', 'Không thể xuất kho: ' . $e->getMessage());
        }

        return redirect()->route('admin.sales-orders.index')->with('success', "Đã xuất kho thành công cho phiếu SO-{$salesOrder->id}!");
    }
}
