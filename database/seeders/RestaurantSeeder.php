<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Restaurant; // تأكد من استدعاء نموذج المطعم
use App\Models\Item;

class RestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. مطعم هاشم (فطور شعبي)
        $hashim = Restaurant::create([
            'name' => 'مطعم هاشم',
            'description' => 'أشهر مطعم للفول والحمص والفلافل في وسط البلد، عمان.',
            'delivery_fee' => 1.50, // رسوم التوصيل بالدينار الأردني
            'phone' => '065678901',
        ]);
        
        // إضافة الأصناف التابعة للمطعم الأول
        $hashim->items()->createMany([
            ['name' => 'طبق فول بالزيت', 'description' => 'طبق فول مدمس بصوص الليمون والزيت', 'price' => 1.25],
            ['name' => 'طبق حمص طحينة', 'description' => 'حمص مطحون ناعم مع الطحينة والزيت', 'price' => 1.75],
            ['name' => 'ساندويش فلافل', 'description' => 'قرصين فلافل مع الخضار', 'price' => 0.50],
        ]);
        
        // 2. مطعم شهرزاد (مشاوي وعرايس)
        $shahrazad = Restaurant::create([
            'name' => 'مطعم شهرزاد (أبو مصباح)',
            'description' => 'مطعم عرايس ومشاوي تقليدي في وسط البلد.',
            'delivery_fee' => 2.00,
            'phone' => '064654321',
        ]);
        
        // إضافة الأصناف التابعة للمطعم الثاني
        $shahrazad->items()->createMany([
            ['name' => 'عرايس لحم', 'description' => 'لحم مفروم مشوي داخل الخبز', 'price' => 4.50],
            ['name' => 'مشاوي مشكلة (صحن)', 'description' => 'مزيج من الكباب والشقف', 'price' => 9.00],
            ['name' => 'كنافة نابلسية', 'description' => 'حلوى نابلسية شهيرة بالجبنة والقطر', 'price' => 2.50],
        ]);
        
        // 3. مطعم الأكلات الأردنية
        $jordanian = Restaurant::create([
            'name' => 'مطعم طيبات الأردن',
            'description' => 'أصالة المطبخ الأردني (منسف ومقلوبة).',
            'delivery_fee' => 3.00,
            'phone' => '065554433',
        ]);

        // إضافة الأصناف التابعة للمطعم الثالث
        $jordanian->items()->createMany([
            ['name' => 'وجبة منسف (فردي)', 'description' => 'لحم ضأن مطبوخ بالجميد مع الأرز والمكسرات.', 'price' => 10.00],
            ['name' => 'وجبة مقلوبة دجاج', 'description' => 'أرز، دجاج، وخضار مقلية.', 'price' => 7.50],
        ]);
    }
    
}
