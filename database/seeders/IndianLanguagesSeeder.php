<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Language;

class IndianLanguagesSeeder extends Seeder
{
    public function run(): void
    {
        $languages = [
            ['code' => 'hi', 'name' => 'Hindi'],
            ['code' => 'bn', 'name' => 'Bengali'],
            ['code' => 'te', 'name' => 'Telugu'],
            ['code' => 'mr', 'name' => 'Marathi'],
            ['code' => 'ta', 'name' => 'Tamil'],
            ['code' => 'gu', 'name' => 'Gujarati'],
            ['code' => 'kn', 'name' => 'Kannada'],
            ['code' => 'ml', 'name' => 'Malayalam'],
            ['code' => 'pa', 'name' => 'Punjabi'],
            ['code' => 'ur', 'name' => 'Urdu'],
            ['code' => 'or', 'name' => 'Odia'],
        ];

        foreach ($languages as $language) {
            Language::firstOrCreate(['code' => $language['code']], [
                'name' => $language['name'],
                'is_active' => true, // default them to active
            ]);
        }
    }
}
