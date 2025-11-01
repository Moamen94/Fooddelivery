<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Item; // يفترض وجود نموذج للأصناف
use App\Models\Restaurant; // يفترض وجود نموذج للمطاعم

class CartController extends Controller
{
    /**
     * عرض محتويات عربة التسوق.
     * * @return \Illuminate\View\View
     */
    public function index()
    {
        $cart = Session::get('cart', []);
        $restaurantName = Session::get('cart_restaurant_name', 'غير محدد');
        
        return view('cart.index', compact('cart', 'restaurantName'));
    }

    /**
     * إضافة صنف إلى العربة أو زيادة كميته.
     * * @param  \Illuminate\Http\Request  $request
     * @param  int  $itemId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function add(Request $request, $itemId)
    {
        // جلب معلومات الصنف من قاعدة البيانات
        $item = Item::find($itemId);

        if (!$item) {
            return redirect()->back()->with('error', 'الصنف غير موجود.');
        }

        $restaurantId = $item->restaurant_id;
        $restaurantName = $item->restaurant->name ?? 'غير معروف';

        $currentCart = Session::get('cart', []);
        $currentRestaurantId = Session::get('cart_restaurant_id');

        // التحقق من المطعم
        if (!empty($currentCart) && $currentRestaurantId !== $restaurantId) {
            // إذا كانت العربة ليست فارغة والمطعم الحالي مختلف، نقوم بمسح العربة أولاً.
            Session::forget('cart');
            Session::forget('cart_restaurant_id');
            Session::forget('cart_restaurant_name');
            $currentCart = [];
            Session::flash('warning', 'تم مسح محتويات العربة لأنك قمت باختيار صنف من مطعم جديد.');
        }

        // حفظ معلومات المطعم إذا كانت العربة فارغة أو تم مسحها
        Session::put('cart_restaurant_id', $restaurantId);
        Session::put('cart_restaurant_name', $restaurantName);

        // كمية الصنف المراد إضافتها (تكون 1 افتراضياً)
        $quantityToAdd = (int) $request->input('quantity', 1);
        
        // التحقق مما إذا كان الصنف موجوداً بالفعل في العربة
        if (isset($currentCart[$itemId])) {
            $currentCart[$itemId]['quantity'] += $quantityToAdd;
        } else {
            // إضافة صنف جديد
            $currentCart[$itemId] = [
                "id" => $itemId,
                "name" => $item->name,
                "price" => $item->price,
                "quantity" => $quantityToAdd,
                "restaurant_id" => $restaurantId,
            ];
        }

        Session::put('cart', $currentCart);

        return redirect()->back()->with('success', $item->name . ' تم إضافته إلى العربة.');
    }

    /**
     * إزالة صنف محدد أو إنقاص كميته.
     * * @param  \Illuminate\Http\Request  $request
     * @param  int  $itemId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function remove(Request $request, $itemId)
    {
        $currentCart = Session::get('cart');

        if (isset($currentCart[$itemId])) {
            $action = $request->input('action', 'decrement'); // 'decrement' أو 'remove_all'
            
            if ($action === 'remove_all' || $currentCart[$itemId]['quantity'] <= 1) {
                unset($currentCart[$itemId]);
                Session::flash('success', 'تم إزالة الصنف من العربة.');
            } else {
                $currentCart[$itemId]['quantity']--;
                Session::flash('success', 'تم إنقاص الكمية.');
            }
            
            Session::put('cart', $currentCart);

            // التحقق من العربة بعد التعديل
            if (empty($currentCart)) {
                $this->clear();
            }
        }
        
        return redirect()->back();
    }
    
    /**
     * مسح عربة التسوق بالكامل.
     * * @return \Illuminate\Http\RedirectResponse
     */
    public function clear()
    {
        Session::forget('cart');
        Session::forget('cart_restaurant_id');
        Session::forget('cart_restaurant_name');

        return redirect()->route('cart.index')->with('success', 'تم مسح العربة بالكامل.');
    }
    
    /**
     * إعادة توجيه المستخدم إلى صفحة إتمام الطلب (Checkout).
     * * ملاحظة: هذا المسار أصبح غير مستخدم لأننا استخدمنا Route::get('/checkout') للعرض.
     * يمكنك استخدام هذه الدالة إذا كنت بحاجة لمعالجة أي منطق قبل إعادة التوجيه.
     * * @return \Illuminate\Http\RedirectResponse
     */
    public function checkout()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'العربة فارغة، لا يمكن إتمام الطلب.');
        }
        
        return redirect()->route('checkout.index');
    }
}
