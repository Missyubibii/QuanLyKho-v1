<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên khách hàng (bắt buộc)
            $table->string('contact_person')->nullable(); // Người liên hệ
            $table->string('email')->unique()->nullable(); // Email (duy nhất)
            $table->string('phone')->nullable(); // Số điện thoại
            $table->timestamps();
            $table->softDeletes(); // Thêm soft deletes [cite: 28]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
