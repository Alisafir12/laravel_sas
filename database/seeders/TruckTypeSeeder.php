<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TruckType;
use Illuminate\Support\Facades\DB;

class TruckTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // حذف القديم وتصفير العداد
        TruckType::query()->delete();
        try {
            DB::statement("DELETE FROM sqlite_sequence WHERE name='truck_types'");
        } catch (\Throwable $e) {
            // تجاهل في حال عدم دعم المحرك لهذا الأمر
        }
        $truckTypes = [
            [
                'name_ar' => 'شاحنة صغيرة',
                'name_en' => 'Small Truck',
                'description_ar' => 'شاحنة =صغيرة مناسبة للشحنات الخفيفة',
                'description_en' => 'Small truck suitable for light shipments',
                'capacity' => '2 طن',
                'base_price' => 150.00,
                'price_per_km' => 2.50,
                'is_active' => true,
                'icon_url' => 'https://cdn.jsdelivr.net/gh/tabler/tabler-icons@v2.47.0/icons/truck.svg',
            ],
            [
                'name_ar' => 'شاحنة متوسطة',
                'name_en' => 'Medium Truck',
                'description_ar' => 'شاحنة متوسطة مناسبة للشحنات المتوسطة',
                'description_en' => 'Medium truck suitable for medium shipments',
                'capacity' => '5 طن',
                'base_price' => 250.00,
                'price_per_km' => 3.50,
                'is_active' => true,
                'icon_url' => 'https://cdn.jsdelivr.net/gh/tabler/tabler-icons@v2.47.0/icons/truck.svg',
            ],
            [
                'name_ar' => 'شاحنة كبيرة',
                'name_en' => 'Large Truck',
                'description_ar' => 'شاحنة كبيرة مناسبة للشحنات الثقيلة',
                'description_en' => 'Large truck suitable for heavy shipments',
                'capacity' => '10 طن',
                'base_price' => 400.00,
                'price_per_km' => 5.00,
                'is_active' => true,
                'icon_url' => 'https://cdn.jsdelivr.net/gh/tabler/tabler-icons@v2.47.0/icons/truck.svg',
            ],
            [
                'name_ar' => 'شاحنة نقل أثاث',
                'name_en' => 'Furniture Truck',
                'description_ar' => 'شاحنة مخصصة لنقل الأثاث والمفروشات',
                'description_en' => 'Truck specialized for furniture and furnishings',
                'capacity' => '3 طن',
                'base_price' => 300.00,
                'price_per_km' => 4.00,
                'is_active' => true,
                'icon_url' => 'https://cdn.jsdelivr.net/gh/tabler/tabler-icons@v2.47.0/icons/truck.svg',
            ],
            [
                'name_ar' => 'شاحنة تبريد',
                'name_en' => 'Refrigerated Truck',
                'description_ar' => 'شاحنة مبردة لنقل المواد الغذائية',
                'description_en' => 'Refrigerated truck for food transportation',
                'capacity' => '4 طن',
                'base_price' => 350.00,
                'price_per_km' => 4.50,
                'is_active' => true,
                'icon_url' => 'https://cdn.jsdelivr.net/gh/tabler/tabler-icons@v2.47.0/icons/truck.svg',
            ],
        ];

        foreach ($truckTypes as $truckType) {
            TruckType::create($truckType);
        }
    }
}
