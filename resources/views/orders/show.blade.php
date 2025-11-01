@extends('layouts.app')

@section('title', 'تفاصيل الطلب')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            {{-- 1. بيانات الطلب الوهمية (للاختبار) --}}
            @php
                $order = (object) [
                    'id' => '002B',
                    'restaurant_name' => 'برجر كينج',
                    'restaurant_address' => 'دوار الداخلية، مجمع القاسم',
                    'date' => '2025-10-24 19:15',
                    'status' => 'processing',
                    'delivery_address' => 'عمّان، الجاردنز، شارع وصفي التل، مبنى 50، الطابق 3',
                    'phone' => '+962 77 XXX XXXX',
                    'notes' => 'يرجى دق الباب برفق، والحرص على أن يكون المشروب بارداً.',
                    'subtotal' => 8.75,
                    'delivery_fee' => 3.00,
                    'total' => 11.75,
                    'payment_method' => 'cash',
                    'items' => [
                        (object)['name' => 'وجبة وابر بالجبنة', 'quantity' => 1, 'price' => 5.50],
                        (object)['name' => 'بطاطا حجم كبير', 'quantity' => 1, 'price' => 1.75],
                        (object)['name' => 'سفن أب', 'quantity' => 2, 'price' => 0.75],
                    ]
                ];

                $status_map = [
                    'pending' => ['color' => 'warning', 'text' => 'قيد الانتظار'],
                    'processing' => ['color' => 'info', 'text' => 'قيد التحضير والتوصيل'],
                    'delivered' => ['color' => 'success', 'text' => 'تم التوصيل'],
                    'cancelled' => ['color' => 'danger', 'text' => 'ملغي'],
                ];
                $current_status = $status_map[$order->status] ?? ['color' => 'secondary', 'text' => 'غير معروف'];
            @endphp

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="fw-bold text-dark">
                    <i class="fas fa-receipt me-2 text-orange"></i> تفاصيل الطلب #{{ $order->id }}
                </h1>
                <span class="badge bg-{{ $current_status['color'] }} p-2 fs-6 shadow-sm">
                    {{ $current_status['text'] }}
                </span>
            </div>

            {{-- 2. معلومات الطلب والتوصيل --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light fw-bold">
                    معلومات عامة
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <p class="mb-1 text-muted small">المطعم:</p>
                            <h5 class="fw-bold text-orange">{{ $order->restaurant_name }}</h5>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="mb-1 text-muted small">تاريخ ووقت الطلب:</p>
                            <h5 class="fw-bold">{{ date('Y/m/d H:i', strtotime($order->date)) }}</h5>
                        </div>
                        <div class="col-md-12 mb-3">
                            <p class="mb-1 text-muted small">عنوان التوصيل:</p>
                            <h5 class="fw-bold">{{ $order->delivery_address }}</h5>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="mb-1 text-muted small">رقم التواصل:</p>
                            <h5 class="fw-bold">{{ $order->phone }}</h5>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="mb-1 text-muted small">طريقة الدفع:</p>
                            <h5 class="fw-bold text-capitalize">
                                @if ($order->payment_method == 'cash')
                                    <i class="fas fa-money-bill-wave me-1"></i> دفع نقدي عند الاستلام
                                @else
                                    <i class="fas fa-credit-card me-1"></i> دفع إلكتروني
                                @endif
                            </h5>
                        </div>
                        @if ($order->notes)
                            <div class="col-12 border-top pt-3 mt-3">
                                <p class="mb-1 text-muted small">ملاحظات العميل:</p>
                                <div class="alert alert-light border small">
                                    {{ $order->notes }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="row">
                
                {{-- 3. قائمة الأصناف --}}
                <div class="col-lg-7 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-light fw-bold">
                            قائمة الأصناف المطلوبة
                        </div>
                        <ul class="list-group list-group-flush">
                            @foreach ($order->items as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge bg-secondary me-2">{{ $item->quantity }}x</span>
                                        {{ $item->name }}
                                    </div>
                                    <span class="fw-bold">{{ number_format($item->price * $item->quantity, 2) }} JOD</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- 4. ملخص الفاتورة --}}
                <div class="col-lg-5 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-orange text-white fw-bold">
                            ملخص الدفع
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>المجموع الفرعي للأصناف:</span>
                                <span class="fw-bold">{{ number_format($order->subtotal, 2) }} JOD</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>رسوم التوصيل:</span>
                                <span class="fw-bold">{{ number_format($order->delivery_fee, 2) }} JOD</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold text-success fs-5 mt-3 pt-3 border-top">
                                <span>المجموع الكلي المدفوع:</span>
                                <span>{{ number_format($order->total, 2) }} JOD</span>
                            </div>

                            @if ($order->status == 'delivered')
                                <div class="mt-4 pt-3 border-top text-center">
                                    <p class="text-success fw-bold mb-1">
                                        <i class="fas fa-thumbs-up me-1"></i> تم تقييم الطلب بنجاح.
                                    </p>
                                </div>
                            @elseif ($order->status == 'cancelled')
                                <div class="mt-4 pt-3 border-top text-center">
                                    <p class="text-danger fw-bold mb-1">
                                        <i class="fas fa-info-circle me-1"></i> تم إلغاء هذا الطلب.
                                    </p>
                                </div>
                            @else
                                <div class="mt-4 pt-3 border-top text-center">
                                    <button class="btn btn-outline-danger btn-sm" disabled>
                                        <i class="fas fa-times me-1"></i> إلغاء الطلب (متاح خلال أول 5 دقائق)
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div> {{-- end row --}}

            {{-- زر العودة --}}
            <div class="text-center mt-5">
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-right me-1"></i> العودة لقائمة الطلبات
                </a>
            </div>

        </div>
    </div>
</div>

<style>
/* الأنماط الإضافية من orders/index.blade.php لتوحيد العلامة التجارية */
.text-orange {
    color: #ff8c00 !important;
}
.bg-orange {
    background-color: #ff8c00 !important;
}
</style>
@endsection
