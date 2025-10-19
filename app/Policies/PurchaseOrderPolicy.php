<?php

namespace App\Policies;

use App\Models\PurchaseOrder;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PurchaseOrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // CHO PHÉP: Admin và User đều có thể tạo phiếu
        return in_array($user->role, ['admin', 'user']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PurchaseOrder $purchaseOrder): bool
    {
        // CHO PHÉP: Admin và User đều có thể sửa, nhưng chỉ khi phiếu ở trạng thái 'pending'
        return in_array($user->role, ['admin', 'user']) && $purchaseOrder->status === 'pending';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PurchaseOrder $purchaseOrder): bool
    {
        // CHO PHÉP: Admin và User đều có thể xóa, nhưng chỉ khi phiếu chưa hoàn thành ('completed')
        return in_array($user->role, ['admin', 'user']) && $purchaseOrder->status !== 'completed';
    }

    /**
     * Determine whether the user can receive the model.
     * Đây là hành động xác nhận đã nhận hàng.
     */
    public function receive(User $user, PurchaseOrder $purchaseOrder): bool
    {
        // CHỈ ADMIN: Chỉ admin mới có thể xác nhận nhập kho, và chỉ khi phiếu ở trạng thái 'pending'
        return $user->role === 'admin' && $purchaseOrder->status === 'pending';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return false;
    }
}
