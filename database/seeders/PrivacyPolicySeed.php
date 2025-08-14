<?php

namespace Database\Seeders;

use App\Models\PrivacyPolicy;
use Illuminate\Database\Seeder;

class PrivacyPolicySeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PrivacyPolicy::create([
            'content' => [
                'en' => 'Privacy Policy',
                'ar' => 'سياسة الخصوصية',
            ],
        ]);
    }
}
