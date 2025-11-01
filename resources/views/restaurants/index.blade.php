@extends('layouts.app')

@section('title', 'اطلب طعامك - توصيل سريع')

@section('header')
    توصيل الطعام 🚚
@endsection

@section('content')

<div class="row mb-4 justify-content-center">
    <div class="col-md-8 col-lg-6">
        <!-- **1. تعديل العنوان ليكون أبسط ومركّز** -->        <h2 class="section-title text-center display-5 mb-4">اكتشف مطاعم مدينتك</h2>
        
        <!-- النموذج الصحيح لعملية البحث --><form action="{{ route('restaurants.index') }}" method="GET">
            <div class="input-group search-bar shadow-sm">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" 
                       name="query" 
                       class="form-control border-start-0 border-end-0 py-3" 
                       placeholder="اسم المطعم، نوع الطعام، أو العنوان..."
                       value="{{ $searchQuery ?? '' }}">
                
                <button class="btn btn-orange" type="submit">بحث</button>
            </div>
        </form>
    </div>
</div>

<div class="row mt-5">
    <!-- **تعديل: توسيط العنوان في الشاشات الكبيرة** -->    <div class="col-md-12 text-center"> 
        <h3 class="section-subtitle d-inline-block border-bottom border-4 border-orange pb-2">
            @if ($searchQuery)
                نتائج البحث عن: "<span class="text-primary">{{ $searchQuery }}</span>"
            @else
                🔥 المطاعم المقترحة لك
            @endif
        </h3>
        <p class="text-muted">استمتع بأشهى الوجبات من أفضل المطاعم في منطقتك.</p>
    </div>
</div>

<div class="row">
    @forelse($restaurants as $restaurant) 
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
        <div class="card restaurant-card shadow-sm border-0 h-100">
            <!-- 1. منطق الصورة المحدث: نستخدم دالة url() بدلاً من asset() -->
            @php
                $fallbackImages = [
                    'https://images.pexels.com/photos/103566/pexels-photo-103566.jpeg?auto=compress&cs=tinysrgb&w=600', 
                    'https://images.pexels.com/photos/1487511/pexels-photo-1487511.jpeg?auto=compress&cs=tinysrgb&w=600', 
                    'https://images.pexels.com/photos/70497/pexels-photo-70497.jpeg?auto=compress&cs=tinysrgb&w=600', 
                    'https://images.pexels.com/photos/1640777/pexels-photo-1640777.jpeg?auto=compress&cs=tinysrgb&w=600', 
                    'https://images.pexels.com/photos/5638210/pexels-photo-5638210.jpeg?auto=compress&cs=tinysrgb&w=600', 
                ];
                
                $id = $restaurant->id;
                $basePath = 'rest_images/';
                
                // تحديد رابط الصورة البديلة الخارجية (الخيار الأخير)
                $fallbackUrl = $fallbackImages[($id - 1) % count($fallbackImages)];
                
                // **** التغيير هنا: استخدام دالة url() بدلاً من asset() ****
                $urlJpg = url($basePath . "res_{$id}.jpg");
                $urlPng = url($basePath . "res_{$id}.png");
                $urlWebP = url($basePath . "res_{$id}.webp");

                // 2. إنشاء سلسلة المحاولات لـ onerror (باستخدام chr(39) لضمان عدم تداخل علامات الاقتباس)
                $sq = chr(39); // Single Quote character
                
                $onErrorChain = "this.onerror=null; "; // لمنع التكرار اللانهائي
                
                // محاولة .png بعد فشل .jpg
                $onErrorChain .= "if (this.src.indexOf('.jpg') > -1) { this.src={$sq}{$urlPng}{$sq}; }";
                
                // محاولة .webp بعد فشل .png
                $onErrorChain .= "else if (this.src.indexOf('.png') > -1) { this.src={$sq}{$urlWebP}{$sq}; }";
                
                // إذا فشلت جميع المحاولات المحلية، تحميل الـ fallback الخارجي
                $onErrorChain .= "else { this.src={$sq}{$fallbackUrl}{$sq}; }";
                
                // 1. رابط الصورة الافتراضي: نجعل المتصفح يحاول تحميلها بامتداد .jpg أولاً (الأكثر شيوعاً)
                $imageUrl = $urlJpg;
            @endphp
            
            <img src="{{ $imageUrl }}" 
                 class="card-img-top restaurant-img" 
                 alt="{{ $restaurant->name }}"
                 onerror="{{ $onErrorChain }}"> 
            
            <div class="card-body">
                <h5 class="card-title">{{ $restaurant->name }}</h5>
                <p class="card-text text-muted">{{ Str::limit($restaurant->description, 50) }}</p>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <!-- 2. تعديل عرض التقييم: عرض القيمة الحقيقية أو لا شيء إذا كانت غير موجودة -->@if ($restaurant->rating)
                        <span class="rating-badge badge bg-warning text-dark p-2"><i class="fas fa-star me-1"></i> {{ number_format($restaurant->rating, 1) }}</span>
                    @else
                        <span class="rating-badge badge bg-secondary text-white p-2">جديد</span>
                    @endif
                    <a href="{{ route('restaurants.show', $restaurant->id) }}" class="btn btn-sm btn-outline-primary view-btn fw-bold">تصفح القائمة</a>
                </div>
            </div>
            <div class="card-footer bg-light border-top-0 d-flex justify-content-end">
                 <span class="delivery-fee text-dark fw-bold">رسوم التوصيل: {{ number_format($restaurant->delivery_fee, 2) }} دينار</span>
            </div>
        </div>
    </div>
    @empty 
    {{-- جزء لعرض رسالة إذا لم تكن هناك مطاعم --}}
        <div class="col-12 text-center mt-5 p-5 bg-light rounded-3">
            <i class="fas fa-utensils fa-3x text-secondary mb-3"></i>
            @if ($searchQuery)
                <p class="lead">عذراً، لم نجد مطاعم تطابق بحثك: <strong>"{{ $searchQuery }}"</strong>. حاول بكلمة مفتاحية مختلفة.</p>
            @else
                <p class="lead">عذراً، لا توجد مطاعم متاحة حالياً في منطقتك. سنضيف المزيد قريباً!</p>
            @endif
                
        </div>
    @endforelse
</div>
<!-- نحتاج لبعض التنسيقات الإضافية ليكون المظهر جميلاً ومناسباً للتوصيل --><style>
    .section-title {
        color: #343a40; 
        font-weight: 700;
    }
    .restaurant-card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 12px;
        overflow: hidden;
    }
    .restaurant-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    .restaurant-img {
        height: 200px; /* ارتفاع ثابت للصور */
        object-fit: cover;
    }
    .badge {
        font-size: 0.9em;
    }
    /* تعريف اللون البرتقالي المخصص للمطابقة */
    .border-orange {
        border-color: #ff5722 !important;
    }
    .btn-orange {
        background-color: #ff5722; /* لون برتقالي حيوي */
        border-color: #ff5722;
        color: white;
        transition: background-color 0.2s;
    }
    .btn-orange:hover {
        background-color: #e64a19;
        color: white;
    }
    .search-bar .input-group-text {
        border-right: none;
        color: #6c757d;
        border-radius: 8px 0 0 8px;
    }
    .search-bar input.form-control {
        border-left: none;
        border-right: none;
    }
    .search-bar .btn {
        border-radius: 0 8px 8px 0;
    }
</style>

@endsection