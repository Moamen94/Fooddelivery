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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // ربط الطلب بالمستخدم (إذا كان مسجلاً)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            
            // ربط الطلب بالمطعم
            $table->foreignId('restaurant_id')->constrained()->onDelete('cascade');
            
            // معلومات العميل والتوصيل
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->text('delivery_address');
            
            // تفاصيل الدفع والإجمالي
            $table->decimal('subtotal', 8, 2); // الإجمالي قبل رسوم التوصيل
            $table->decimal('delivery_fee', 8, 2); // رسوم التوصيل
            $table->decimal('total_amount', 8, 2); // الإجمالي النهائي
            $table->string('payment_method')->default('Cash on Delivery');
            $table->string('status')->default('Pending'); // حالة الطلب
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
