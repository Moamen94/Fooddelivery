<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Order; // يجب استيراد نموذج الطلب
use App\Models\Item;  // يجب استيراد نموذج الصنف

class OrderItem extends Model
{
    use HasFactory;

    // اسم الجدول في قاعدة البيانات
    protected $table = 'order_items';

    /**
     * الحقول التي يمكن ملؤها جماعياً.
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id',
        'item_id',
        'quantity',
        'price', // السعر المحفوظ وقت الشراء
    ];

    /**
     * علاقة الصنف مع الطلب الرئيسي.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * علاقة الصنف مع نموذج الصنف الأصلي (Item Model).
     * هذه العلاقة تسمح لنا بجلب اسم الصنف الحالي ومعلوماته الأصلية.
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}