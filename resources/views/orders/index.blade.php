@extends('layouts.app')

@section('title', 'قائمة الطلبات')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="text-center mb-5 fw-bold text-orange">
                <i class="fas fa-history me-2"></i> سجل طلباتي
            </h1>

            @php
                // بيانات وهمية للاختبار حتى يتم ربطها بالمتحكم الحقيقي
                $orders = [
                    (object)['id' => '001A', 'restaurant_name' => 'مطعم البيتزا الذهبية', 'total' => 15.50, 'status' => 'pending', 'date' => '2025-10-25 14:30'],
                    (object)['id' => '002B', 'restaurant_name' => 'برجر كينج', 'total' => 8.75, 'status' => 'processing', 'date' => '2025-10-24 19:15'],
                    (object)['id' => '003C', 'restaurant_name' => 'مطعم الشاورما الأصيل', 'total' => 12.00, 'status' => 'delivered', 'date' => '2025-10-23 12:00'],
                    (object)['id' => '004D', 'restaurant_name' => 'البيتزا الذهبية', 'total' => 22.90, 'status' => 'cancelled', 'date' => '2025-10-21 17:55'],
                ];
            @endphp
            
            @forelse ($orders as $order)
                <div class="card shadow-sm mb-4 order-card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            
                            {{-- عمود التفاصيل الأساسية --}}
                            <div class="col-md-5 mb-3 mb-md-0">
                                <h5 class="fw-bold text-dark mb-1">
                                    الطلب من: {{ $order->restaurant_name }}
                                </h5>
                                <p class="text-muted small mb-1">
                                    <i class="fas fa-hashtag me-1"></i> رقم الطلب: #{{ $order->id }}
                                </p>
                                <p class="text-muted small mb-0">
                                    <i class="fas fa-calendar-alt me-1"></i> تاريخ الطلب: {{ date('Y/m/d H:i', strtotime($order->date)) }}
                                </p>
                            </div>

                            {{-- عمود حالة الطلب --}}
                            <div class="col-md-4 mb-3 mb-md-0">
                                @php
                                    $status_map = [
                                        'pending' => ['color' => 'warning', 'icon' => 'clock'],
                                        'processing' => ['color' => 'info', 'icon' => 'sync-alt'],
                                        'delivered' => ['color' => 'success', 'icon' => 'check-circle'],
                                        'cancelled' => ['color' => 'danger', 'icon' => 'times-circle'],
                                    ];
                                    $current_status = $status_map[$order->status] ?? ['color' => 'secondary', 'icon' => 'question-circle'];
                                @endphp

                                <span class="badge bg-{{ $current_status['color'] }} text-capitalize p-2 fs-6">
                                    <i class="fas fa-{{ $current_status['icon'] }} me-1"></i>
                                    @if ($order->status == 'pending')
                                        قيد الانتظار
                                    @elseif ($order->status == 'processing')
                                        قيد التحضير والتوصيل
                                    @elseif ($order->status == 'delivered')
                                        تم التوصيل
                                    @elseif ($order->status == 'cancelled')
                                        ملغي
                                    @else
                                        غير معروف
                                    @endif
                                </span>
                            </div>

                            {{-- عمود المبلغ والإجراءات --}}
                            <div class="col-md-3 text-md-end">
                                <h5 class="fw-bold text-orange mb-2">{{ number_format($order->total, 2) }} JOD</h5>
                                
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-secondary">
                                    التفاصيل <i class="fas fa-chevron-left me-1"></i>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info text-center" role="alert">
                    <h4 class="alert-heading"><i class="fas fa-box-open me-2"></i> لا توجد طلبات سابقة.</h4>
                    <p>عندما تبدأ في الطلب، ستظهر طلباتك هنا لتتمكن من تتبعها.</p>
                    <hr>
                    <a href="{{ route('restaurants.index') }}" class="btn btn-orange">ابدأ بطلبك الأول</a>
                </div>
            @endforelse

        </div>
    </div>
</div>

<style>
/* لتنسيق البطاقات والألوان بشكل أفضل */
.text-orange {
    color: #ff8c00 !important; /* لون برتقالي لعلامتنا التجارية */
}
.btn-orange {
    background-color: #ff8c00;
    border-color: #ff8c00;
    color: white;
}
.btn-orange:hover {
    background-color: #e67e00;
    border-color: #e67e00;
    color: white;
}
.order-card {
    transition: transform 0.2s ease-in-out;
    border-right: 5px solid #ff8c00; /* شريط جانبي برتقالي خفيف */
}
.order-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
}
</style>
@endsection
