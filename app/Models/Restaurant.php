<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;   // 💡 يجب استيراد نموذج المستخدم
use App\Models\Item;   // 💡 يجب استيراد نموذج الصنف
use App\Models\Order;  // 💡 يجب استيراد نموذج الطلب
use App\Models\Review; // 💡 يجب استيراد نموذج المراجعة


class Restaurant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'address',
        'phone',
        'user_id',
    ];

    /**
     * علاقة مع المستخدم (مالك المطعم)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * علاقة مع عناصر القائمة (الطعام)
     */
    public function items(): HasMany // استخدم HasMany للوضوح
    {
        return $this->hasMany(Item::class); 
    }

    /**
     * علاقة مع الطلبات
     */
    public function orders(): HasMany // استخدم HasMany للوضوح
    {
        return $this->hasMany(Order::class);
    }

    /**
     * علاقة مع المراجعات
     */
    public function reviews(): HasMany // استخدم HasMany للوضوح
    {
        return $this->hasMany(Review::class);
    }

    /**
     * حساب متوسط التقييم
     */
    public function averageRating(): float
    {
        if ($this->reviews()->count() > 0) {
            // تأكد أن الدالة avg() لا تعيد NULL إذا لم تكن هناك تقييمات
            return (float) $this->reviews()->avg('rating'); 
        }

        return 0.0;
    }
}
