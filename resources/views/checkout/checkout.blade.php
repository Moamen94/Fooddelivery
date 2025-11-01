@extends('layouts.app')

@section('title', 'إتمام الطلب')

@section('content')

<div class="row checkout-page">
    <h2 class="section-title text-center mb-4">🛒 إتمام الطلب</h2>
    
    <div class="col-lg-8">
        {{-- هنا سنضع قسم معلومات العميل والتوصيل --}}
        @include('checkout.customer_details')
        
        {{-- هنا سنضع قسم طرق الدفع وزر التأكيد --}}
        @include('checkout.payment')
    </div>
    
    <div class="col-lg-4">
        {{-- هنا سنضع قسم ملخص الطلب --}}
        @include('checkout.summary')
    </div>
</div>

@endsection