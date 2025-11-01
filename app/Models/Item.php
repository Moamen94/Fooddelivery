<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Restaurant;
class Item extends Model
{
    use HasFactory;

    /**
     * الحقول المسموح بتعبئتها
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'restaurant_id',
        'name',
        'description',
        'price',
        'is_available', // التأكد من إضافة هذا الحقل
    ];

    /**
     * تعريف علاقة الصنف مع المطعم
     * كل صنف ينتمي إلى مطعم واحد.
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class); // المطعم ينتمي إلى صنف واحد
    }

    /**
     * الحصول على حالة توفر العنصر.
     * على سبيل المثال: إذا كان العنصر متاحًا أو غير متاح.
     */
    public function isAvailable(): bool
    {
        return $this->is_available;
    }
}
