<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        Contact::create([
            'school_name' => 'Yayasan Perguruan Gajah Mada',
            'address' => ' Jl. HM. Said No.19, Gaharu, Kec. Medan Tim., Kota Medan, Sumatera Utara - 20233',
            'phone' => '061-4514978',
            'phone_alt' => '081256623526',
            'email' => 'ypgajahmada19@gmail.com',
            'website' => 'https://gajahmada.sch.id',
            'whatsapp' => '081256623526',
            'maps_embed' => null,
            'latitude' => 3.6036406656028164,
            'longitude' => 98.68242841269667,
            'social_media' => [
                'facebook' => 'https://www.facebook.com/ypgajahmada',
                'twitter' => 'https://twitter.com/ypgajahmada',
                'instagram' => 'https://www.instagram.com/ypgajahmada_19',
                'youtube' => 'https://www.youtube.com/@ypgajahmada',
                'tiktok' => 'https://www.tiktok.com/@ypgajahmada',
            ],
        ]);
    }
}