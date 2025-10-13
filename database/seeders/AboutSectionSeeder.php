<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\about_section;

class AboutSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        about_section::create([
            'type' => 'kontak',
            'judul' => 'email',
            'isi' => 'tastyfood@gmail.com',
        ]);

        about_section::create([
            'type' => 'kontak',
            'judul' => 'phone',
            'isi' => '+62 812 3456 7890',
        ]);

        about_section::create([
            'type' => 'kontak',
            'judul' => 'location',
            'isi' => 'Kota Bandung, Jawa Barat',
        ]);

        about_section::create([
            'type' => 'kontak',
            'judul' => 'maps_url',
            'isi' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d268680.56171590183!2d107.4786890829219!3d-6.903421282744104!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6398252477f%3A0x146a1f93d3e815b2!2sBandung%2C%20Kota%20Bandung%2C%20Jawa%20Barat!5e1!3m2!1sid!2sid!4v1752551961932!5m2!1sid!2sid',
        ]);
    }
}
