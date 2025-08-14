<?php

namespace Database\Seeders;

use App\Models\AboutUs;
use Illuminate\Database\Seeder;

class AboutUsSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AboutUs::create([
            'title' => [
                'en' => 'About Us',
                'ar' => 'من نحن'
            ],
            'description' => [
                'en' => 'Laravel will use the name of the migration to attempt to guess the name of the table and whether or not the migration will be creating a new table. If Laravel is able to determine the table name from the migration name, Laravel will pre-fill the generated migration file with the specified table. Otherwise, you may simply specify the table in the migration file manually.',
                'ar' => 'سيستخدم لارافيل اسم الترحيل لمحاولة تخمين اسم الجدول ومعرفة ما إذا كان الترحيل سيُنشئ جدولًا جديدًا أم لا. إذا تمكن لارافيل من تحديد اسم الجدول من اسم الترحيل، فسيملأ ملف الترحيل المُولّد مسبقًا بالجدول المحدد. وإلا، يمكنك ببساطة تحديد الجدول في ملف الترحيل يدويًا.'
            ],
            'image' => 'assets/img/flags/egypt_flag.jpg',
        ]);
    }
}
