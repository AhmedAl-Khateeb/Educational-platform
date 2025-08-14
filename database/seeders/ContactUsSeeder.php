<?php

namespace Database\Seeders;

use App\Models\ContactUs;
use Illuminate\Database\Seeder;

class ContactUsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ContactUs::create([
            'phone' => '0123456789',
            'email' => 'kZPZ0@example.com',
            'address' => 'Cairo, Egypt'
        ]);
    }
}
