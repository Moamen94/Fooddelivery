<div class="card checkout-summary-card mb-4">
    <div class="card-header bg-light fw-bold">
        <i class="fas fa-file-invoice me-2"></i> ملخص الطلب
    </div>
    <div class="card-body">
        
        <h5 class="fw-bold text-orange mb-3">من مطعم: **{{ Session::get('cart_restaurant_name') ?? 'مطعم غير محدد' }}**</h5>

        {{-- تفاصيل العناصر --}}
        @php
            $subtotal = 0;
            $deliveryFee = 3.00; // مثال لرسوم التوصيل
            $cartItems = Session::get('cart', []);
        @endphp
        
        <ul class="list-group list-group-flush mb-3">
            @forelse ($cartItems as $item)
                @php
                    $itemTotal = $item['price'] * $item['quantity'];
                    $subtotal += $itemTotal;
                @endphp
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-secondary me-2">{{ $item['quantity'] }}x</span>
                        {{ $item['name'] }}
                    </div>
                    <span class="fw-bold">{{ number_format($itemTotal, 2) }} JOD</span>
                </li>
            @empty
                <li class="list-group-item text-center text-muted">العربة فارغة!</li>
            @endforelse
        </ul>

        {{-- ملخص الحساب --}}
        <div class="mt-4 pt-3 border-top">
            <div class="d-flex justify-content-between mb-2">
                <span>المجموع الفرعي:</span>
                <span class="fw-bold">{{ number_format($subtotal, 2) }} JOD</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>رسوم التوصيل:</span>
                <span class="fw-bold">{{ number_format($deliveryFee, 2) }} JOD</span>
            </div>
            <div class="d-flex justify-content-between fw-bold text-success fs-5 mt-3 pt-3 border-top">
                <span>المجموع الكلي:</span>
                <span>{{ number_format($subtotal + $deliveryFee, 2) }} JOD</span>
            </div>
        </div>

    </div>
</div>