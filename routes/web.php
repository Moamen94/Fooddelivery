<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\CartController; 
use App\Http\Controllers\OrderController; 
use App\Http\Controllers\PrivacyPolicyController; 

/*
|----------------------------------------------------------------------
| Web Routes
|----------------------------------------------------------------------
| هذه المسارات محملة بواسطة RouteServiceProvider وتضم جميع مسارات تطبيقك.
*/

// =========================================================================
// 1. مسارات المطاعم (Restaurant Routes) - متاحة للجميع
// =========================================================================

// المسار الرئيسي / لاستعراض جميع المطاعم
Route::get('/', [RestaurantController::class, 'index'])->name('restaurants.index');

// المسار لعرض تفاصيل مطعم واحد وأصنافه
Route::get('/restaurants/{restaurant}', [RestaurantController::class, 'show'])->name('restaurants.show');


// =========================================================================
// 2. مسارات عربة التسوق (Cart Routes) - متاحة للجميع
// =========================================================================
Route::prefix('cart')->group(function () {
    // عرض محتويات العربة
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    
    // إضافة صنف إلى العربة
    Route::post('/add/{itemId}', [CartController::class, 'add'])->name('cart.add');
    
    // إزالة صنف محدد أو إنقاص الكمية
    Route::post('/remove/{itemId}', [CartController::class, 'remove'])->name('cart.remove');
    
    // مسح العربة بالكامل
    Route::post('/clear', [CartController::class, 'clear'])->name('cart.clear');
    
    // **تم إزالة مسار الـ POST Checkout القديم من هنا**
});


// =========================================================================
// 3. مسارات لوحة التحكم والمستخدم (Authentication Routes)
// =========================================================================

// مسار لوحة التحكم الافتراضي
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// مسارات تتطلب تسجيل الدخول (AUTH MIDDLEWARE GROUP)
Route::middleware('auth')->group(function () {
    
    // ---------------------------------------------------------------------
    // 3.1. مسارات إتمام الطلب (Checkout Routes) - تم إضافتها هنا
    // ---------------------------------------------------------------------
    Route::get('/checkout', function () {
        // التحقق من أن العربة ليست فارغة قبل عرض صفحة إتمام الطلب
        if (empty(session('cart', []))) {
            return redirect()->route('cart.index')->with('status', 'العربة فارغة، لا يمكن إتمام الطلب.');
        }
        return view('checkout'); // عرض الملف Blade: resources/views/checkout.blade.php
    })->name('checkout.index');
    
    // معالجة إرسال طلب الدفع
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
    
    // ---------------------------------------------------------------------
    // 3.2. مسارات الصفحة الشخصية (Profile)
    // ---------------------------------------------------------------------
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ---------------------------------------------------------------------
    // 3.3. مسارات الطلبات (Orders)
    // ---------------------------------------------------------------------
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('orders.index'); // عرض جميع الطلبات
        Route::get('/{order}', [OrderController::class, 'show'])->name('orders.show'); // عرض تفاصيل الطلب
        Route::post('/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus'); // تحديث حالة الطلب
    });
});

// =========================================================================
// 4. مسارات عامة أخرى
// =========================================================================

// مسار سياسة الخصوصية
Route::get('/privacy-policy', function () {
    return view('privacy-policy'); // صفحة سياسة الخصوصية
})->name('privacy.policy'); // تحديد اسم المسار

// ملف مسارات المصادقة (Auth)
require __DIR__.'/auth.php';