<x-app-layout>
<x-slot name="header">
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
عربة التسوق
</h2>
</x-slot>

<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

            {{-- رسائل النظام --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            {{-- رأس العربة (اسم المطعم) --}}
            <h3 class="text-xl font-bold mb-6 text-gray-700">
                المطعم المحدد: <span class="text-indigo-600">{{ $restaurantName }}</span>
            </h3>

            @if (empty($cart))
                {{-- العربة فارغة --}}
                <div class="text-center py-10 border rounded-lg bg-gray-50">
                    <p class="text-gray-500 text-lg">عربة التسوق فارغة حاليًا. ابدأ بإضافة الأصناف!</p>
                    <a href="{{ route('restaurants.index') }}" class="mt-4 inline-block text-indigo-600 hover:text-indigo-800 font-medium">
                        استعراض المطاعم
                    </a>
                </div>
            @else
                {{-- عرض الأصناف في العربة --}}
                <div class="space-y-4">
                    @foreach ($cart as $item)
                        <div class="flex justify-between items-center border-b pb-4 pt-2">
                            {{-- تفاصيل الصنف --}}
                            <div>
                                <p class="text-lg font-semibold text-gray-800">{{ $item['name'] }}</p>
                                <p class="text-sm text-gray-500">
                                    السعر: {{ number_format($item['price'], 2) }} JOD
                                </p>
                            </div>
                            
                            {{-- الكمية وأزرار التحكم (تم تحسين التصميم) --}}
                            <div class="flex items-center space-x-4 rtl:space-x-reverse">
                                {{-- عرض الكمية --}}
                                <span class="text-lg text-gray-700 font-bold">
                                    الكمية: {{ $item['quantity'] }}
                                </span>

                                {{-- نموذج إزالة صنف (إنقاص الكمية) --}}
                                <form action="{{ route('cart.remove', ['itemId' => $item['id']]) }}" method="POST">
                                    @csrf
                                    {{-- تم تغيير التصميم لجعله أكثر وضوحاً كزر --}}
                                    <button type="submit" class="p-2 text-red-500 hover:text-white hover:bg-red-500 rounded-full border border-red-400 transition duration-150 shadow-sm" title="إنقاص الكمية">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- الإجمالي ومسح العربة --}}
                <div class="mt-6 pt-6 border-t border-gray-200 flex justify-between items-center">
                    <div class="text-2xl font-bold text-gray-800">
                        الإجمالي الفرعي: <span class="text-green-600">{{ number_format($subtotal, 2) }} JOD</span>
                    </div>
                    
                    {{-- زر مسح العربة --}}
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm text-red-500 hover:text-red-700 transition duration-150">
                            مسح العربة بالكامل
                        </button>
                    </form>
                </div>

                {{-- زر إتمام الطلب (Checkout) --}}
                <div class="mt-8 text-center">
                    <form action="{{ route('cart.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-lg transition duration-200">
                            إتمام الطلب والدفع
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>


</x-app-layout>
