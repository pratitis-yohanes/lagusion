<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Pujian & Penyembahan', 'slug' => 'pujian-penyembahan', 'description' => 'Lagu-lagu pujian dan penyembahan kepada Tuhan', 'icon' => '🙏', 'sort_order' => 1],
            ['name' => 'Allah Bapa', 'slug' => 'allah-bapa', 'description' => 'Lagu-lagu tentang Allah Bapa, Pencipta langit dan bumi', 'icon' => '✝️', 'sort_order' => 2],
            ['name' => 'Yesus Kristus', 'slug' => 'yesus-kristus', 'description' => 'Lagu-lagu tentang Yesus Kristus, kehidupan, pengorbanan, dan kasih-Nya', 'icon' => '✨', 'sort_order' => 3],
            ['name' => 'Roh Kudus', 'slug' => 'roh-kudus', 'description' => 'Lagu-lagu tentang Roh Kudus dan kuasa-Nya', 'icon' => '🕊️', 'sort_order' => 4],
            ['name' => 'Alkitab & Firman Tuhan', 'slug' => 'alkitab-firman-tuhan', 'description' => 'Lagu-lagu tentang Firman Tuhan dan kebenaran Alkitab', 'icon' => '📖', 'sort_order' => 5],
            ['name' => 'Gereja & Persekutuan', 'slug' => 'gereja-persekutuan', 'description' => 'Lagu-lagu tentang gereja, persekutuan, dan pelayanan', 'icon' => '⛪', 'sort_order' => 6],
            ['name' => 'Iman & Pengharapan', 'slug' => 'iman-pengharapan', 'description' => 'Lagu-lagu tentang iman, pengharapan, dan kepercayaan', 'icon' => '💪', 'sort_order' => 7],
            ['name' => 'Doa & Penyerahan', 'slug' => 'doa-penyerahan', 'description' => 'Lagu-lagu doa dan penyerahan diri kepada Tuhan', 'icon' => '🙌', 'sort_order' => 8],
            ['name' => 'Penginjilan & Misi', 'slug' => 'penginjilan-misi', 'description' => 'Lagu-lagu tentang penginjilan dan misi pekabaran', 'icon' => '🌍', 'sort_order' => 9],
            ['name' => 'Sabat', 'slug' => 'sabat', 'description' => 'Lagu-lagu tentang hari Sabat yang kudus', 'icon' => '🌅', 'sort_order' => 10],
            ['name' => 'Baptisan & Perjamuan', 'slug' => 'baptisan-perjamuan', 'description' => 'Lagu-lagu untuk baptisan dan perjamuan kudus', 'icon' => '💧', 'sort_order' => 11],
            ['name' => 'Pernikahan & Keluarga', 'slug' => 'pernikahan-keluarga', 'description' => 'Lagu-lagu tentang pernikahan, keluarga, dan rumah tangga', 'icon' => '💒', 'sort_order' => 12],
            ['name' => 'Kedatangan Yesus Kedua Kali', 'slug' => 'kedatangan-yesus', 'description' => 'Lagu-lagu tentang kedatangan Yesus yang kedua kali', 'icon' => '👑', 'sort_order' => 13],
            ['name' => 'Surga & Tanah Baru', 'slug' => 'surga-tanah-baru', 'description' => 'Lagu-lagu tentang surga, tanah baru, dan kehidupan kekal', 'icon' => '🌈', 'sort_order' => 14],
            ['name' => 'Penutup & Berkat', 'slug' => 'penutup-berkat', 'description' => 'Lagu-lagu penutup ibadah dan berkat', 'icon' => '🎶', 'sort_order' => 15],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
