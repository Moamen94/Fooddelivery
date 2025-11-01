<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User; // التأكد من استيراد نموذج المستخدم
use App\Models\Restaurant; // التأكد من استيراد نموذج المطعم
use App\Models\OrderItem; // التأكد من استيراد نموذج أصناف الطلب

class Order extends Model
{
    use HasFactory;

    /**
     * الحقول التي يمكن ملؤها جماعياً (Mass assignable).
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'restaurant_id',
        'subtotal',
        'delivery_fee',
        'total',
        'status',
        'delivery_address',
        'delivery_city',
        'customer_phone',
        'customer_name',
        'notes',
        'payment_method',
    ];

    /**
     * علاقة الطلب مع المستخدم (المستخدم الذي قام بالطلب).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * علاقة الطلب مع المطعم (المطعم الذي تم الطلب منه).
     */
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * علاقة الطلب مع الأصناف المطلوبة (العديد من الأصناف).
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}