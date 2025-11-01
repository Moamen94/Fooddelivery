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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // ربط تفاصيل الصنف بالطلب الرئيسي
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            
            // تفاصيل الصنف الذي تم طلبه
            $table->string('item_name');
            $table->decimal('price', 8, 2); // سعر الوحدة في وقت الطلب
            $table->integer('quantity');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};