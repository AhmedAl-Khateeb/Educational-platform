<?php

namespace Database\Seeders;

use App\Models\TermsAndCondition;
use Illuminate\Database\Seeder;

class TermsAndConditionSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TermsAndCondition::create([
            'content' => [
                'ar' => 'الشروط والأحكام',
                'en' => 'Terms and Conditions'
            ],
        ]);
    }
}
