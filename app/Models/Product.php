<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'name',
        'sku',
        'quantity',
        'supplier_id',
        'category_id',
        'unit',
        'min_stock',
        'description',
        'image',
        'barcode',
        'price_buy',
        'price_sell',
        'status'
    ];

    // Relationships
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function inventoryMovements()
    {
        return $this->hasMany(InventoryMovement::class);
    }
    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
    public function salesOrderItems()
    {
        return $this->hasMany(SalesOrderItem::class);
    }
    // Nếu cần variants: public function variants() { return $this->hasMany(ProductVariant::class); } (tạo model riêng nếu phức tạp)

    // Scope cho filter
    public function scopeFilter($query, array $filters)
    {
        if ($filters['search'] ?? false) {
            $query->where('name', 'like', '%' . $filters['search'] . '%')
                ->orWhere('sku', 'like', '%' . $filters['search'] . '%');
        }
        if ($filters['category_id'] ?? false) {
            $query->where('category_id', $filters['category_id']);
        }
        if ($filters['low_stock'] ?? false) {
            $query->whereColumn('quantity', '<', 'min_stock');
        }
        // Thêm filter khác: supplier_id, price range, v.v.
    }
}
