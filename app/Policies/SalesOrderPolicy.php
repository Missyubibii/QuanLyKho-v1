<?php

namespace App\Policies;

use App\Models\SalesOrder;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SalesOrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Cho phép tất cả người dùng đã đăng nhập xem danh sách
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SalesOrder $salesOrder): bool
    {
        // Cho phép tất cả người dùng đã đăng nhập xem chi tiết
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
    public function update(User $user, SalesOrder $salesOrder): bool
    {
        // CHO PHÉP: Admin và User đều có thể sửa, nhưng chỉ khi phiếu ở trạng thái 'pending'
        return in_array($user->role, ['admin', 'user']) && $salesOrder->status === 'pending';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SalesOrder $salesOrder): bool
    {
        // CHO PHÉP: Admin và User đều có thể xóa, nhưng chỉ khi phiếu chưa được xuất kho ('shipped')
        return in_array($user->role, ['admin', 'user']) && $salesOrder->status !== 'shipped';
    }

    /**
     * Determine whether the user can ship the model.
     * Đây là hành động xác nhận cuối cùng.
     */
    public function ship(User $user, SalesOrder $salesOrder): bool
    {
        // CHỈ ADMIN: Chỉ admin mới có thể xuất kho, và chỉ khi phiếu ở trạng thái 'pending'
        return $user->role === 'admin' && $salesOrder->status === 'pending';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, SalesOrder $salesOrder): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, SalesOrder $salesOrder): bool
    {
        return false;
    }
}
