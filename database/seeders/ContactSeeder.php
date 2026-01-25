<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        Contact::create([
            'school_name' => 'SMA Swasta Harapan Medan',
            'address' => 'Alamat Jalan, Imam Bonjol No. 35 Medan, Kelurahan Jati, Kecamatan Medan Maimun, Kota Medan - 20152',
            'phone' => '061-4554242',
            'phone_alt' => '081279871821',
            'email' => 'smaharasal@gmail.com',
            'website' => 'https://www.smaharapanmedan.sch.id',
            'whatsapp' => '081279871821',
            'maps_embed' => null, // Add Google Maps embed code here
            'latitude' => 3.5952, // Example coordinates for Medan
            'longitude' => 98.6722,
            'social_media' => [
                'facebook' => 'https://www.facebook.com/SmaharapanMedan',
                'twitter' => 'https://twitter.com/smaharapanmedan',
                'instagram' => 'https://www.instagram.com/sma_harapan1_medan',
                'youtube' => 'https://www.youtube.com/@smaharapan1medan22',
                'tiktok' => 'https://www.tiktok.com/@smaharapan1_medan',
            ],
        ]);
    }
}