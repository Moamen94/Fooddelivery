<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
    <div class="container-fluid max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <a class="navbar-brand d-flex align-items-center" href="{{ route('restaurants.index') }}">
            <i class="fas fa-utensils me-2 app-icon-logo fs-4"></i>
            <span class="logo-text fs-4 fw-bold">MealExpress</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                
                {{-- رابط المطاعم --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('restaurants.index') ? 'active fw-bold' : '' }}" href="{{ route('restaurants.index') }}">
                        {{ __('المطاعم') }}
                    </a>
                </li>
                
                @if (Auth::check())
                {{-- رابط لوحة التحكم --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" href="{{ route('dashboard') }}">
                        {{ __('لوحة التحكم') }}
                    </a>
                </li>
                @endif
            </ul>

            <ul class="navbar-nav d-flex align-items-center mb-2 mb-lg-0">
                
                @php
                    $cartRestaurantName = Session::get('cart_restaurant_name'); 
                @endphp

                @if ($cartRestaurantName)
                    <li class="nav-item me-4 d-none d-lg-block">
                        <span class="badge bg-info text-dark px-3 py-2">
                            {{ __('عربة من') }}: **{{ $cartRestaurantName }}**
                        </span>
                    </li>
                @endif
                
                {{-- رابط العربة --}}
                <li class="nav-item me-4">
                    <a class="nav-link {{ request()->routeIs('cart.index') ? 'active text-orange' : '' }}" href="{{ route('cart.index') }}">
                        <i class="fas fa-shopping-cart me-1"></i>
                        {{ __('العربة') }} ({{ count(Session::get('cart', [])) }})
                    </a>
                </li>

                @if (Auth::check())
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle custom-user-btn" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-name-text">{{ Auth::user() ? Auth::user()->name : 'المستخدم' }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            {{-- رابط الملف الشخصي --}}
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    {{ __('الصفحة الشخصية') }}
                                </a>
                            </li>
                            {{-- زر تسجيل الخروج --}}
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <a class="dropdown-item" href="{{ route('logout') }}" 
                                       onclick="event.preventDefault(); this.closest('form').submit();">
                                        {{ __('تسجيل الخروج') }}
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link text-gray-600" href="{{ route('login') }}">
                            {{ __('دخول') }}
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-orange" href="{{ route('register') }}">
                            {{ __('تسجيل') }}
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>