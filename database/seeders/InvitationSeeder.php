<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invitation; // <-- PASTIKAN BARIS INI ADA!

class InvitationSeeder extends Seeder
{
    public function run(): void
    {
        Invitation::create([
            'slug' => 'romeo-juliet',
            'title_event' => 'Pernikahan Romeo & Juliet',
            'groom_name' => 'Romeo Montague',
            'groom_info' => 'Putra dari Bapak Lord Montague & Ibu Lady Montague',
            'bride_name' => 'Juliet Capulet',
            'bride_info' => 'Putri dari Bapak Lord Capulet & Ibu Lady Capulet',
            'akad_date' => '2026-12-20 08:00:00',
            'akad_location' => 'Masjid Agung Kota',
            'reception_date' => '2026-12-20 11:00:00',
            'reception_location' => 'Ballroom Hotel Grand, Jakarta',
            'gmaps_link' => 'https://maps.google.com',
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_holder' => 'Romeo Montague',
        ]);
    }
}