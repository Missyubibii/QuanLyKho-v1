<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Thêm dòng này

class Supplier extends Model
{
    use HasFactory, SoftDeletes; // Thêm SoftDeletes

    protected $fillable = [
        'name',
        'contact_person',
        'email',
        'phone',
    ];

    // Relationships
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
}
