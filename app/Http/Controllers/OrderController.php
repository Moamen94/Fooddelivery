<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Restaurant;
use App\Models\User; // لاستخدامه في جلب المستخدم الحالي

class OrderController extends Controller
{
    /**
     * عرض قائمة الطلبات الخاصة بالمستخدم الحالي.
     * * @return \Illuminate\View\View
     */
    public function index()
    {
        // جلب جميع الطلبات التي قام بها المستخدم الحالي، مرتبة تنازلياً حسب تاريخ الإنشاء
        $orders = Auth::user()->orders()
                      ->with('restaurant') // جلب بيانات المطعم المرتبط بالطلب لتحسين الأداء
                      ->orderBy('created_at', 'desc')
                      ->paginate(10);
        
        return view('orders.index', compact('orders'));
    }

    /**
     * عرض تفاصيل طلب محدد.
     * * @param  \App\Models\Order  $order
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show(Order $order)
    {
        // التحقق من أن المستخدم الحالي هو مالك الطلب
        if ($order->user_id !== Auth::id()) {
            return redirect()->route('orders.index')->with('error', 'ليس لديك صلاحية الوصول إلى هذا الطلب.');
        }

        // تحميل علاقات الطلب (الأصناف والمطعم)
        $order->load(['items', 'restaurant']);
        
        return view('orders.show', compact('order'));
    }

    /**
     * تخزين طلب جديد بعد عملية إتمام الطلب (Checkout).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // 1. التحقق من صحة البيانات
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:50',
            'notes' => 'nullable|string|max:500',
            'payment_method' => 'required|string|in:cash,online', // حالياً نعتمد النقد فقط
        ]);

        // 2. التحقق من العربة
        $cart = Session::get('cart', []);
        $restaurantId = Session::get('cart_restaurant_id');

        if (empty($cart) || !$restaurantId) {
            return redirect()->route('cart.index')->with('error', 'العربة فارغة أو معلومات المطعم غير متوفرة.');
        }

        // 3. حساب الإجماليات
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // قيمة رسوم التوصيل (يمكن جلبها من إعدادات أو قاعدة بيانات)
        $deliveryFee = 3.00;
        $total = $subtotal + $deliveryFee;

        // 4. بدء عملية الحفظ في قاعدة البيانات (Transaction)
        // لضمان حفظ الطلب والأصناف التابعة له معاً أو عدم حفظ أي منهما في حالة الفشل
        try {
            DB::beginTransaction();

            // إنشاء الطلب الرئيسي
            $order = Order::create([
                'user_id' => Auth::id(),
                'restaurant_id' => $restaurantId,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $total,
                'status' => 'Pending', // حالة الطلب الافتراضية
                'delivery_address' => $request->address,
                'delivery_city' => $request->city,
                'customer_phone' => $request->phone,
                'customer_name' => $request->name,
                'notes' => $request->notes,
                'payment_method' => $request->payment_method,
            ]);

            // إضافة أصناف الطلب
            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'item_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'], // سعر الصنف وقت الطلب
                ]);
            }

            // تأكيد الحفظ
            DB::commit();

            // 5. مسح العربة بعد نجاح الطلب
            Session::forget(['cart', 'cart_restaurant_id', 'cart_restaurant_name']);
            
            // 6. إعادة التوجيه إلى صفحة تفاصيل الطلب مع رسالة نجاح
            return redirect()->route('orders.show', $order)->with('success', 'تم تأكيد طلبك بنجاح! شكراً لك.');

        } catch (\Exception $e) {
            DB::rollBack(); // التراجع عن الحفظ في حالة حدوث أي خطأ
            // يمكنك تسجيل الخطأ هنا باستخدام Logger
            
            return redirect()->back()->with('error', 'حدث خطأ أثناء معالجة طلبك. يرجى المحاولة مرة أخرى: ' . $e->getMessage());
        }
    }

    /**
     * تحديث حالة طلب محدد (عادة ما يستخدم من قبل لوحة الإدارة).
     * * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, Order $order)
    {
        // يفضل إضافة صلاحيات هنا (مثلاً: التحقق من أن المستخدم الحالي هو مسؤول أو مالك المطعم)
        if (!Auth::user()->isAdmin) { 
            return redirect()->back()->with('error', 'ليس لديك صلاحية لتحديث حالة الطلب.');
        }

        $request->validate([
            'status' => 'required|string|in:Pending,Preparing,Out for Delivery,Delivered,Cancelled',
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }
}