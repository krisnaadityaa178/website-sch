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
                'value' => 'Yayasan Perguruan Gajah Mada Medan',
                'type' => 'text',
                'group' => 'general',
            ],
            [
                'key' => 'site_tagline',
                'value' => 'Membentuk Anak Berkarakter, Berprestasi, dan Siap Menghadapi Masa Depan. ',
                'type' => 'text',
                'group' => 'general',
            ],
            [
                'key' => 'site_description',
                'value' => 'Sekolah Gajah Mada adalah sekolah swasta yang menyelenggarakan pendidikan jenjang TK, SD, SMP, dan SMA.',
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
                'value' => '',
                'type' => 'textarea',
                'group' => 'footer',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}