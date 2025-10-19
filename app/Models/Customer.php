<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\SalesOrder;

class Customer extends Model
{
    use HasFactory, SoftDeletes; // Thêm SoftDeletes

    protected $fillable = [
        'name',
        'contact_person',
        'email',
        'phone',
    ];

    // Mối quan hệ: Một khách hàng có nhiều đơn hàng
    // public function salesOrders()
    // {
    //     return $this->hasMany(SalesOrder::class);
    // }
}
