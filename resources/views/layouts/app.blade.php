<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> 

    <style>
        /* ------------------------------------------- */
        /* I. التناسق الأساسي والواجهة العامة */
        /* ------------------------------------------- */
        body {
            font-family: 'figtree', 'Arial', sans-serif; 
            background-color: #ffffff;
            color: #333333;
        }
        
        .min-h-screen {
            background-color: #f4f4f4; /* خلفية رمادية فاتحة جداً للمنطقة الخارجية */
            padding-bottom: 50px;
        }

        /* تحسين مظهر الحاوية الرئيسية (Main) */
        main.container {
            margin-top: 20px;
            margin-bottom: 50px;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06); 
        }

        /* تنسيق الرأس (Header) - شريط العنوان */
        header {
            background-color: #ffffff;
            padding: 20px 0;
            border-bottom: 1px solid #eeeeee;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        }

        /* تنسيق عنوان الصفحة (H1) */
        header h1.display-4 {
            font-size: 2.5rem;
            font-weight: 600;
            color: #1a202c;
            margin: 0;
        }

        /* ------------------------------------------- */
        /* II. التعديلات الخاصة بالشعار (Logo) */
        /* ------------------------------------------- */
        
        .app-logo { 
            max-height: 40px; 
            width: auto;
        }

        .logo-text { 
            color: #FF8C00 !important; /* اللون البرتقالي المطلوب */
            font-weight: 700;
            font-size: 1.6rem;
        }
        
        .app-icon-logo {
            color: #FF8C00; /* لتلوين أيقونة الشعار بالبرتقالي */
        }

        .navbar-brand {
             color: #FF8C00;
        }
        
        /* ------------------------------------------- */
        /* III. التنسيقات العامة لتطبيق توصيل الطعام */
        /* ------------------------------------------- */

        /* اللون البرتقالي الأساسي للأزرار */
        .btn-orange {
            background-color: #FF8C00;
            border-color: #FF8C00;
            color: #ffffff;
            font-weight: 500;
        }

        .btn-orange:hover {
            background-color: #e67e00;
            border-color: #e67e00;
        }

        /* شريط البحث */
        .search-bar {
            max-width: 600px;
            margin: 20px auto 30px auto;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            border-radius: 10px;
            overflow: hidden;
        }

        .search-bar .input-group-text {
            background-color: #ffffff;
            border-right: none;
            color: #FF8C00;
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }

        .search-bar .form-control {
            border-left: none;
            box-shadow: none !important;
        }

        /* تنسيق بطاقة المطعم */
        .restaurant-card {
            border: none;
            border-radius: 12px;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            overflow: hidden;
            height: 100%; 
        }

        .restaurant-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .restaurant-img {
            height: 180px;
            object-fit: cover;
        }

        .restaurant-card .card-body {
            padding-bottom: 10px;
        }

        /* شارة التقييم (Rating) */
        .rating-badge {
            background-color: #4CAF50; 
            color: white;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        /* رسوم التوصيل */
        .delivery-fee {
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: 500;
        }

        .section-title {
            color: #1a202c;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }

        .section-subtitle {
            color: #FF8C00;
            font-weight: 600;
            margin-top: 20px;
            margin-bottom: 15px;
            border-bottom: 2px solid #ff8c0022;
            display: inline-block;
            padding-bottom: 5px;
        }
        
        /* ------------------------------------------- */
        /* IV. تنسيقات صفحة تفاصيل المطعم (Detail Page) */
        /* ------------------------------------------- */

        .cover-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .info-bar {
            padding: 20px;
            background-color: #ffffff;
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
            margin-top: -30px; 
            position: relative;
            z-index: 10;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .restaurant-title {
            color: #1a202c;
            font-weight: 700;
        }

        .detail-badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .rating-badge-green {
            background-color: #4CAF50;
            color: white;
        }

        .delivery-info {
            background-color: #f0f0f0;
            color: #6c757d;
        }

        .tag-list .tag-item {
            display: inline-block;
            background-color: #ffe0b2; 
            color: #FF8C00;
            padding: 5px 10px;
            border-radius: 20px;
            margin-right: 5px;
            font-size: 0.85rem;
        }

        .category-list {
            top: 20px; 
            border: 1px solid #eeeeee;
            border-radius: 8px;
            padding: 10px 0;
        }

        .category-header {
            padding: 10px 15px;
            font-weight: 700;
            color: #1a202c;
            border-bottom: 1px solid #eeeeee;
            margin-bottom: 5px;
        }

        .list-group-item-action:hover {
            color: #FF8C00;
            background-color: #fff3e0;
        }

        .category-title {
            color: #FF8C00;
            font-weight: 600;
            margin-bottom: 15px;
            border-left: 5px solid #FF8C00;
            padding-left: 10px;
        }

        .menu-item-card {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            transition: box-shadow 0.2s;
        }

        .menu-item-card:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .menu-item-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
        }

        .item-name {
            font-weight: 600;
            color: #1a202c;
        }

        .item-price {
            font-weight: 700;
            color: #FF8C00;
            font-size: 1.1rem;
        }

        .add-to-cart-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 1.1rem;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        /* ------------------------------------------- */
        /* V. تنسيقات شريط التنقل الاحترافي (Navbar) */
        /* ------------------------------------------- */

        /* تنسيق اسم المستخدم لجعله نظيفاً */
        .custom-user-btn {
            padding: 8px 10px; /* لتوفير مساحة للنقر */
            border-radius: 5px;
            background-color: transparent !important;
            border: none !important;
        }

        .user-name-text {
            font-weight: 600;
            color: #4a5568 !important; /* لون داكن قليلاً لاسم المستخدم */
        }

        .custom-user-btn:hover {
            background-color: #f7f7f7 !important; /* خلفية فاتحة عند المرور فوقه */
            color: #FF8C00 !important;
        }

        /* إصلاح التنسيق في القائمة المنسدلة (لتجنب التداخل) */
        /* ملاحظة: هذه التنسيقات تعتمد على الطريقة التي يتم بها توليد قائمة Dropdown من x-dropdown */
        .dropdown-menu {
            border: 1px solid rgba(0, 0, 0, .15);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, .175);
            min-width: 15rem; 
        }

    </style>
</head>
<body class="antialiased"> 
    <div class="min-h-screen">
        @include('layouts.navigation')

        @isset($header)
            <header class="mb-0"> 
                <div class="container py-4">
                    <h1 class="display-4">@yield('header')</h1>
                </div>
            </header>
        @endisset

        <main class="container">
            {{-- إصلاح الخطأ: استبدال {{ $slot }} بـ @yield('content') --}}
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
