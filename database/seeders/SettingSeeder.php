<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'site_name',
                'value' => 'SMA Swasta Harapan Medan',
                'type' => 'text',
                'group' => 'general',
            ],
            [
                'key' => 'site_tagline',
                'value' => 'Mewujudkan Generasi Unggul di Bidang Iman, Ilmu dan Amal',
                'type' => 'text',
                'group' => 'general',
            ],
            [
                'key' => 'site_description',
                'value' => 'SMA Swasta Harapan Medan adalah sekolah menengah atas yang berfokus pada pengembangan karakter dan prestasi akademik siswa.',
                'type' => 'textarea',
                'group' => 'general',
            ],
            [
                'key' => 'site_logo',
                'value' => null,
                'type' => 'image',
                'group' => 'general',
            ],
            
            // Statistics
            [
                'key' => 'total_students',
                'value' => '653',
                'type' => 'text',
                'group' => 'statistics',
            ],
            [
                'key' => 'total_teachers',
                'value' => '48',
                'type' => 'text',
                'group' => 'statistics',
            ],
            [
                'key' => 'total_achievements',
                'value' => '16',
                'type' => 'text',
                'group' => 'statistics',
            ],
            
            // Footer Settings
            [
                'key' => 'footer_about',
                'value' => 'SMA Swasta Harapan Medan berkomitmen untuk memberikan pendidikan berkualitas yang mengembangkan potensi siswa secara holistik.',
                'type' => 'textarea',
                'group' => 'footer',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}