<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
        ]);

        // Create Services
        Service::create([
            'name' => 'Internet Broadband',
            'slug' => 'internet-broadband',
            'description' => 'Layanan internet berkecepatan tinggi dengan jaminan uptime 99.9%. Cocok untuk kebutuhan bisnis dengan bandwidth dedicated dan support 24/7. Kami menyediakan berbagai paket mulai dari 10 Mbps hingga 1 Gbps sesuai dengan kebutuhan bisnis Anda.',
            'price' => 500000,
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'Instalasi Jaringan',
            'slug' => 'instalasi-jaringan',
            'description' => 'Layanan instalasi jaringan profesional untuk gedung perkantoran, pabrik, dan area komersial. Tim teknisi berpengalaman kami akan merancang dan mengimplementasikan infrastruktur jaringan yang optimal untuk kebutuhan bisnis Anda.',
            'price' => null,
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'Maintenance & Support',
            'slug' => 'maintenance-support',
            'description' => 'Layanan maintenance dan support IT untuk menjaga kelancaran operasional bisnis Anda. Tersedia dalam paket bulanan dengan response time yang cepat dan tim support yang profesional.',
            'price' => 1500000,
            'is_active' => true,
        ]);

        // Create Sample Galleries
        Gallery::create([
            'title' => 'Instalasi Jaringan PT ABC',
            'description' => 'Proyek instalasi jaringan fiber optic untuk gedung perkantoran PT ABC',
        ]);

        Gallery::create([
            'title' => 'Maintenance Server Bank XYZ',
            'description' => 'Kegiatan maintenance preventif untuk server bank XYZ',
        ]);

        Gallery::create([
            'title' => 'Tim Teknisi Profesional',
            'description' => 'Tim teknisi kami yang siap melayani kebutuhan jaringan Anda',
        ]);
    }
}
