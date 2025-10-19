<?php
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\Customer;
use App\Models\PurchaseOrder;

// Trang chủ Admin (Dashboard)
Breadcrumbs::for('admin.dashboard', function (BreadcrumbTrail $trail) {
    $trail->push('Bảng điều khiển', route('admin.dashboard'));
});

// Admin > Sản phẩm
Breadcrumbs::for('admin.products.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard'); // Kế thừa từ Dashboard
    $trail->push('Sản phẩm', route('admin.products.index'));
});

// Admin > Sản phẩm > Tạo mới
Breadcrumbs::for('admin.products.create', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.products.index'); // Kế thừa từ danh sách Sản phẩm
    $trail->push('Tạo mới', route('admin.products.create'));
});

// Admin > Sản phẩm > Chỉnh sửa [Tên sản phẩm]
Breadcrumbs::for('admin.products.edit', function (BreadcrumbTrail $trail, Product $product) {
    $trail->parent('admin.products.index');
    $trail->push('Chỉnh sửa: ' . $product->name, route('admin.products.edit', $product));
});

// Admin > Nhà cung cấp
Breadcrumbs::for('admin.suppliers.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Nhà cung cấp', route('admin.suppliers.index'));
});

// Admin > Nhà cung cấp > Tạo mới
Breadcrumbs::for('admin.suppliers.create', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.suppliers.index');
    $trail->push('Tạo mới', route('admin.suppliers.create'));
});

// Admin > Nhà cung cấp > Chỉnh sửa [Tên nhà cung cấp]
Breadcrumbs::for('admin.suppliers.edit', function (BreadcrumbTrail $trail, Supplier $supplier) {
    $trail->parent('admin.suppliers.index');
    $trail->push('Chỉnh sửa: ' . $supplier->name, route('admin.suppliers.edit', $supplier));
});

// LÀM TƯƠNG TỰ CHO CÁC MODULE KHÁC
// Ví dụ cho Danh mục
Breadcrumbs::for('admin.categories.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Danh mục', route('admin.categories.index'));
});

// Ví dụ cho Khách hàng
Breadcrumbs::for('admin.customers.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Khách hàng', route('admin.customers.index'));
});

// Ví dụ cho Phiếu Nhập Kho
Breadcrumbs::for('admin.purchase-orders.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Phiếu Nhập Kho', route('admin.purchase-orders.index'));
});

// Admin > Phiếu Nhập Kho > Chi tiết [ID]
Breadcrumbs::for('admin.purchase-orders.show', function (BreadcrumbTrail $trail, PurchaseOrder $purchaseOrder) {
    $trail->parent('admin.purchase-orders.index');
    $trail->push('Chi tiết #' . $purchaseOrder->id, route('admin.purchase-orders.show', $purchaseOrder));
});
