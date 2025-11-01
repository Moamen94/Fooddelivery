<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('قائمة الطعام في') }} {{ $restaurant->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">{{ __('الأصناف المتوفرة') }}</h3>

                @if ($restaurant->items->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($restaurant->items as $item)
                            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg shadow-md border border-gray-200 dark:border-gray-600 flex flex-col">
                                <h4 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">{{ $item->name }}</h4>
                                <p class="text-gray-600 dark:text-gray-300 flex-grow mb-3">{{ $item->description }}</p>
                                
                                <div class="mt-auto flex justify-between items-center pt-3 border-t border-gray-200 dark:border-gray-600">
                                    <span class="text-lg font-bold text-indigo-600 dark:text-indigo-400">
                                        {{ number_format($item->price, 2) }} {{ __('دينار') }}
                                    </span>
                                    
                                    {{-- هذا سيكون زر الإضافة إلى العربة --}}
                                    <form action="{{ route('cart.add', $item->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}">
                                        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded-lg transition duration-150">
                                            <i class="fas fa-cart-plus me-1"></i> {{ __('إضافة') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center p-10 bg-gray-100 dark:bg-gray-700 rounded-lg">
                        <p class="text-xl text-gray-700 dark:text-gray-300">{{ __('عذراً، لا توجد أصناف متاحة حالياً في هذا المطعم.') }}</p>
                    </div>
                @endif
                
            </div>
        </div>
    </div>
</x-app-layout>