<div class="card shadow-sm mb-4">
    <div class="card-header bg-orange text-white fw-bold">
        <i class="fas fa-map-marker-alt me-2"></i> معلومات التوصيل
    </div>
    <div class="card-body">
        <form id="shipping-form">
            @csrf
            <div class="row g-3">
                
                {{-- الاسم الكامل --}}
                <div class="col-md-6">
                    <label for="name" class="form-label">الاسم الكامل</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ Auth::user()->name ?? '' }}" required>
                </div>

                {{-- رقم الهاتف --}}
                <div class="col-md-6">
                    <label for="phone" class="form-label">رقم الهاتف</label>
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="+962 7XXXXXXXX" required>
                </div>
                
                {{-- العنوان الكامل --}}
                <div class="col-12">
                    <label for="address" class="form-label">العنوان التفصيلي</label>
                    <input type="text" class="form-control" id="address" name="address" placeholder="اسم الشارع - رقم المبنى - الطابق" required>
                </div>
                
                {{-- المدينة/المنطقة --}}
                <div class="col-md-6">
                    <label for="city" class="form-label">المدينة/المنطقة</label>
                    <select class="form-select" id="city" name="city" required>
                        <option selected disabled value="">اختر...</option>
                        <option value="amman">عمّان</option>
                        <option value="zarqa">الزرقاء</option>
                        {{-- يمكن إضافة المزيد من المدن هنا --}}
                    </select>
                </div>
                
                {{-- ملاحظات التوصيل --}}
                <div class="col-12">
                    <label for="notes" class="form-label">ملاحظات إضافية للمطعم/التوصيل (اختياري)</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                </div>
            </div>
        </form>
    </div>
</div>