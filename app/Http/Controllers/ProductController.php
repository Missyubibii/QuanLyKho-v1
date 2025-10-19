<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request as BaseRequest;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Routing\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductsExport;
use App\Imports\ProductsImport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller // Kế thừa từ base Controller
{
    use AuthorizesRequests; // Sử dụng trait để có authorizeResource

    public function __construct()
    {
        // Áp dụng authorizeResource cho các action resource (index, create, store, show, edit, update, destroy)
        $this->authorizeResource(Product::class, 'product');
        // Authorize cho các action custom
        $this->middleware('can:bulkDelete,App\Models\Product')->only('bulkDelete');
        $this->middleware('can:import,App\Models\Product')->only('import');
        $this->middleware('can:export,App\Models\Product')->only('export');
    }

    public function index(BaseRequest $request)
    {
        $products = Product::with(['supplier', 'category'])->filter($request->all())->paginate(8);
        $categories = Category::all();
        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('admin.products.partials.create', compact('categories', 'suppliers'));
    }

    public function store(StoreProductRequest $request) // <-- Dùng StoreProductRequest
    {
        $validated = $request->validated(
            ['image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',]
        ); // Lấy dữ liệu đã xác thực từ StoreProductRequest

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('img/products', 'public');
        }

        Product::create($validated);
        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được tạo!');
    }

    public function show(Product $product)
    {
        // $product->load(['inventoryMovements' => fn($q) => $q->orderBy('created_at', 'desc')]);
        return view('admin.products.partials.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('admin.products.partials.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(BaseRequest $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'price_buy' => 'required|numeric|min:0',
            'price_sell' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('img/products', 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được cập nhật!');
    }

    public function destroy(Product $product)
    {
        if ($product->purchaseOrderItems()->whereHas('purchaseOrder', fn($q) => $q->where('status', 'pending'))->exists()) {
            return back()->with('error', 'Cannot delete product with pending orders!');
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được xóa!');
    }

    public function restore($id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $this->authorize('restore', $product);
        $product->restore();
        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được khôi phục!');
    }

    public function export()
    {
        $this->authorize('export', Product::class);
        return Excel::download(new ProductsExport, 'products.xlsx');
    }

    public function import(BaseRequest $request)
    {
        $this->authorize('import', Product::class);
        $request->validate(['file' => 'required|file|mimes:xlsx,csv']);
        Excel::import(new ProductsImport, $request->file('file'));
        return redirect()->route('admin.products.index')->with('success', 'File sản phẩm đã được nhập!');
    }

    public function bulkDelete(BaseRequest $request)
    {
        $this->authorize('bulkDelete', Product::class);
        $request->validate(['ids' => 'required|array']);
        Product::whereIn('id', $request->ids)->delete();
        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được xóa!');
    }

    public function quickStore(BaseRequest $request)
    {
        Log::info('QuickStore Request:', $request->all());
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:products,name',
                'sku' => 'required|string|max:255|unique:products,sku',
                'supplier_id' => 'nullable|exists:suppliers,id',
                'category_id' => 'nullable|exists:categories,id',
            ], [
                'name.required' => 'Tên sản phẩm là bắt buộc.',
                'name.unique' => 'Tên sản phẩm đã tồn tại.',
                'sku.required' => 'SKU là bắt buộc.',
                'sku.unique' => 'SKU đã tồn tại.',
            ]);

            $product = Product::create($validated + [
            'quantity' => 0,
            'price_buy' => 0,
            'price_sell' => 0,
            'status' => 'in_stock', // Sử dụng giá trị hợp lệ
            'category' => null,
            'unit' => 'psc',
            'min_stock' => 0,
            'image' => null,
            'barcode' => null,
            'description' => null,
            ]);
            Log::info('Product Created:', $product->toArray());
            return response()->json($product);
        } catch (\Exception $e) {
            Log::error('QuickStore Error: ' . $e->getMessage());
            return response()->json(['error' => 'Server error'], 500);
        }
    }
}
