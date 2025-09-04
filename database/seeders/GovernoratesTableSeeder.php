<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GovernoratesTableSeeder extends Seeder
{
    public static int $count = 30;

    public function run(): void
    {
        DB::table('governorates')->insert([
            ['id' => 4,  'name' => json_encode(['ar' => 'القاهرة',       'en' => 'Cairo']),        'code' => 'EG01', 'country_id' => 1],
            ['id' => 5,  'name' => json_encode(['ar' => 'الاسكندرية',    'en' => 'Alexandria']),   'code' => 'EG02', 'country_id' => 1],
            ['id' => 6,  'name' => json_encode(['ar' => 'بورسعيد',       'en' => 'Port Said']),    'code' => 'EG03', 'country_id' => 1],
            ['id' => 7,  'name' => json_encode(['ar' => 'السويس',        'en' => 'Suez']),         'code' => 'EG04', 'country_id' => 1],
            ['id' => 8,  'name' => json_encode(['ar' => 'دمياط',         'en' => 'Damietta']),     'code' => 'EG11', 'country_id' => 1],
            ['id' => 9,  'name' => json_encode(['ar' => 'الدقهلية',      'en' => 'Dakahlia']),     'code' => 'EG12', 'country_id' => 1],
            ['id' => 10, 'name' => json_encode(['ar' => 'الشرقية',       'en' => 'Sharkia']),      'code' => 'EG13', 'country_id' => 1],
            ['id' => 11, 'name' => json_encode(['ar' => 'القليوبية',     'en' => 'Kalyoubia']),    'code' => 'EG14', 'country_id' => 1],
            ['id' => 12, 'name' => json_encode(['ar' => 'كفر الشيخ',     'en' => 'Kafr El-Shikh']), 'code' => 'EG15', 'country_id' => 1],
            ['id' => 13, 'name' => json_encode(['ar' => 'الغربية',       'en' => 'Gharbia']),      'code' => 'EG16', 'country_id' => 1],
            ['id' => 14, 'name' => json_encode(['ar' => 'المنوفية',      'en' => 'Menoufia']),     'code' => 'EG17', 'country_id' => 1],
            ['id' => 15, 'name' => json_encode(['ar' => 'البحيرة',       'en' => 'Behera']),       'code' => 'EG18', 'country_id' => 1],
            ['id' => 16, 'name' => json_encode(['ar' => 'الإسماعيلية',   'en' => 'Ismailia']),     'code' => 'EG19', 'country_id' => 1],
            ['id' => 17, 'name' => json_encode(['ar' => 'الجيزة',        'en' => 'Giza']),         'code' => 'EG21', 'country_id' => 1],
            ['id' => 18, 'name' => json_encode(['ar' => 'بنى سويف',      'en' => 'Beni Suef']),    'code' => 'EG22', 'country_id' => 1],
            ['id' => 19, 'name' => json_encode(['ar' => 'الفيوم',        'en' => 'Fayoum']),       'code' => 'EG23', 'country_id' => 1],
            ['id' => 20, 'name' => json_encode(['ar' => 'المنيا',        'en' => 'Menia']),        'code' => 'EG24', 'country_id' => 1],
            ['id' => 21, 'name' => json_encode(['ar' => 'أسيوط',         'en' => 'Assiut']),       'code' => 'EG25', 'country_id' => 1],
            ['id' => 22, 'name' => json_encode(['ar' => 'سوهاج',         'en' => 'Suhag']),        'code' => 'EG26', 'country_id' => 1],
            ['id' => 23, 'name' => json_encode(['ar' => 'قنا',           'en' => 'Qena']),         'code' => 'EG27', 'country_id' => 1],
            ['id' => 24, 'name' => json_encode(['ar' => 'أسوان',         'en' => 'Aswan']),        'code' => 'EG28', 'country_id' => 1],
            ['id' => 25, 'name' => json_encode(['ar' => 'مدينة الأقصر',  'en' => 'Luxor']),        'code' => 'EG29', 'country_id' => 1],
            ['id' => 26, 'name' => json_encode(['ar' => 'البحر الأحمر',  'en' => 'Red Sea']),      'code' => 'EG31', 'country_id' => 1],
            ['id' => 27, 'name' => json_encode(['ar' => 'الوادى الجديد', 'en' => 'New Valley']),   'code' => 'EG32', 'country_id' => 1],
            ['id' => 28, 'name' => json_encode(['ar' => 'مطروح',         'en' => 'Matrouh']),      'code' => 'EG33', 'country_id' => 1],
            ['id' => 29, 'name' => json_encode(['ar' => 'شمال سيناء',    'en' => 'North Sinai']),  'code' => 'EG34', 'country_id' => 1],
            ['id' => 30, 'name' => json_encode(['ar' => 'جنوب سيناء',    'en' => 'South Sinai']),  'code' => 'EG35', 'country_id' => 1],
        ]);
    }
}
