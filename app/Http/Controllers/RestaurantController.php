<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant; 
use App\Http\Controllers\Controller;
use App\Models\Item; // يجب التأكد من استيراد نموذج Item هنا (ضروري للعلاقة)
use App\Models\Order; // قد نحتاجه إذا كانت هناك علاقات أخرى
use App\Models\Review; // قد نحتاجه إذا كانت هناك علاقات أخرى

class RestaurantController extends Controller
{
    /**
     * عرض قائمة المطاعم مع دعم خاصية البحث.
     */
    public function index(Request $request) 
    {
        // 1. استخراج مصطلح البحث من الرابط (query string)
        $searchQuery = $request->query('query');
        
        // 2. البدء ببناء استعلام قاعدة البيانات (Query Builder)
        $restaurants = Restaurant::query();

        // 3. تطبيق شرط البحث إذا كان هناك مصطلح بحث موجود
        if ($searchQuery) {
            // استخدام LIKE للبحث عن تطابق جزئي في اسم المطعم والوصف
            $restaurants->where('name', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('description', 'LIKE', '%' . $searchQuery . '%');
        }

        // 4. تنفيذ الاستعلام وجلب النتائج
        // يفضل استخدام Pagination بدلاً من get() إذا كانت البيانات كثيرة
        $restaurants = $restaurants->get(); 

        // 5. إرسال النتائج ومصطلح البحث إلى الواجهة (View)
        return view('restaurants.index', [
            'restaurants' => $restaurants,
            'searchQuery' => $searchQuery // تم تمرير مصطلح البحث للواجهة
        ]);
    }
    
    /**
     * عرض المطعم وقائمة الطعام الخاصة به.
     */
    public function show(Restaurant $restaurant)
    {
        // تحميل قائمة الطعام (Items) المرتبطة بالمطعم عبر العلاقة
        $items = $restaurant->items;

        // 💡 تم إلغاء التوقف (dd) الآن بعد التأكد من تحميل البيانات
        return view('restaurants.show', compact('restaurant', 'items'));
    }
}