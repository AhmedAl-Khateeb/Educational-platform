<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            CountrySeeder::class,
            GovernoratesTableSeeder::class,
            AboutUsSeed::class,
            PrivacyPolicySeed::class,
            TermsAndConditionSeed::class,
            ContactUsSeeder::class,
            CategorySeeder::class,
        ]);
    }
}
