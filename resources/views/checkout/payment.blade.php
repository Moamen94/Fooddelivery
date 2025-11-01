<div class="card shadow-sm">
    <div class="card-header bg-orange text-white fw-bold">
        <i class="fas fa-credit-card me-2"></i> طريقة الدفع
    </div>
    <div class="card-body">
        
        <div class="form-check mb-3">
            <input class="form-check-input" type="radio" name="payment_method" id="cash_on_delivery" value="cash" checked>
            <label class="form-check-label fw-bold" for="cash_on_delivery">
                <i class="fas fa-money-bill-wave me-2"></i> الدفع نقداً عند الاستلام
            </label>
            <p class="text-muted small ms-4">ادفع المبلغ بالدينار الأردني مباشرةً لمندوب التوصيل.</p>
        </div>
        
        <div class="form-check mb-4">
            <input class="form-check-input" type="radio" name="payment_method" id="online_payment" value="online" disabled>
            <label class="form-check-label fw-bold text-muted" for="online_payment">
                <i class="fas fa-globe me-2"></i> الدفع الإلكتروني (قريباً)
            </label>
        </div>

        <hr>

        {{-- زر تأكيد الطلب --}}
        <button type="submit" form="shipping-form" class="btn btn-orange btn-lg w-100 mt-3">
            <i class="fas fa-check-circle me-2"></i> تأكيد الطلب ودفع {{ number_format($subtotal + $deliveryFee, 2) }} JOD
        </button>
        
        <p class="text-center text-muted small mt-2">بالضغط على تأكيد، أنت توافق على شروط الخدمة.</p>

    </div>
</div>