<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DarkModeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use \App\Http\Controllers\SupplierController;
use \App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\InventoryMovementController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route cho trang Welcome (Guest và User thường)
Route::get('/', function () {
    $products = Product::where('status', 'active')->latest()->paginate(12);
    return view('welcome', compact('products'));
});

// Route /dashboard sẽ điều hướng người dùng dựa trên vai trò
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect('/');
})->middleware(['auth', 'verified'])->name('dashboard');


// Route cho Profile (người dùng đã đăng nhập)
Route::middleware('auth')->group(function () {
    Route::get('/thong-tin-tai-khoan', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/thong-tin-tai-khoan', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/thong-tin-tai-khoan', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

// Route cho Dark Mode
Route::post('/che-do-hien-thi', [DarkModeController::class, 'toggle'])->name('toggle-dark-mode');

// =================== KHU VỰC CỦA ADMIN ===================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Route cho Admin Dashboard
    Route::get('/trang-chinh', [DashboardController::class, 'index'])->name('dashboard');

    // Các route quản lý sản phẩm
    Route::post('san-pham/bulk-delete', [ProductController::class, 'bulkDelete'])->name('products.bulkDelete');
    Route::post('san-pham/import', [ProductController::class, 'import'])->name('products.import');
    Route::get('san-pham/export', [ProductController::class, 'export'])->name('products.export');
    Route::post('san-pham/{product}/restore', [ProductController::class, 'restore'])->name('products.restore')->withTrashed();
    Route::resource('products', ProductController::class);
    Route::post('/products/quick-store', [ProductController::class, 'quickStore'])->name('products.quick-store');

    // Các route quản lý nhà cung cấp
    Route::resource('suppliers', SupplierController::class);

    // Các route quản lý danh mục
    Route::resource('categories', CategoryController::class);

    // Các route quản lý khách hàng
    Route::resource('customers', CustomerController::class);

    // Route cho Phiếu Nhập Kho
    Route::post('phieu-nhap-kho/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive'])->name('purchase-orders.receive');
    Route::resource('purchase-orders', PurchaseOrderController::class);

    // Route cho Phiếu Xuất Kho
    Route::resource('sales-orders', SalesOrderController::class);
    Route::post('sales-orders/{sales_order}/ship', [SalesOrderController::class, 'ship'])->name('sales-orders.ship');

    // Route cho Lịch sử Tồn kho
    Route::get('/inventory-movements', [InventoryMovementController::class, 'index'])->name('inventory-movements.index');

    // Route cho Báo cáo
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/inventory/export', [ReportController::class, 'exportInventory'])->name('reports.inventory.export');
    Route::get('/reports/movements/export', [ReportController::class, 'exportMovements'])->name('reports.movements.export');
    Route::get('/reports/product/{product}/details', [ReportController::class, 'getProductDetails'])->name('reports.product.details');
});


if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}
