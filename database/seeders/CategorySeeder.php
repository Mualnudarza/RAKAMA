<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

final class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Post categories (clean slugs, no -2 suffix)
            [
                'type' => Category::TYPE_POST,
                'slug' => 'berita',
                'name_id' => 'Berita',
                'name_en' => 'News',
                'description_id' => 'Liputan kegiatan operasional, pencapaian unit usaha, dan pembaruan institusi.',
                'description_en' => 'Coverage of operational activities, business unit milestones, and institutional updates.',
                'sort_order' => 1,
            ],
            [
                'type' => Category::TYPE_POST,
                'slug' => 'artikel',
                'name_id' => 'Artikel',
                'name_en' => 'Articles',
                'description_id' => 'Tulisan analisis, praktik baik tata kelola, dan wawasan manajemen usaha.',
                'description_en' => 'Analytical writing, governance best practices, and enterprise management insights.',
                'sort_order' => 2,
            ],
            [
                'type' => Category::TYPE_POST,
                'slug' => 'pengumuman',
                'name_id' => 'Pengumuman',
                'name_en' => 'Announcements',
                'description_id' => 'Informasi resmi, jadwal layanan, dan pemberitahuan pengadaan atau kemitraan.',
                'description_en' => 'Official notices, service schedules, and procurement or partnership announcements.',
                'sort_order' => 3,
            ],

            // Business unit categories
            [
                'type' => Category::TYPE_BUSINESS_UNIT,
                'slug' => 'perhotelan-dan-properti',
                'name_id' => 'Perhotelan dan Properti',
                'name_en' => 'Hospitality and Property',
                'description_id' => 'Layanan penginapan, gedung konvensi, serta pengelolaan ruang usaha.',
                'description_en' => 'Accommodation services, convention venues, and commercial space management.',
                'sort_order' => 1,
            ],
            [
                'type' => Category::TYPE_BUSINESS_UNIT,
                'slug' => 'kesehatan-dan-pendidikan',
                'name_id' => 'Kesehatan dan Pendidikan',
                'name_en' => 'Health and Education',
                'description_id' => 'Layanan klinik terpadu, laboratorium pengujian, dan pelatihan profesional.',
                'description_en' => 'Integrated clinic services, testing laboratories, and professional training.',
                'sort_order' => 2,
            ],
            [
                'type' => Category::TYPE_BUSINESS_UNIT,
                'slug' => 'kuliner-dan-retail',
                'name_id' => 'Kuliner dan Retail',
                'name_en' => 'Culinary and Retail',
                'description_id' => 'Sentra kuliner, kantin modern, katering institusi, dan gerai ritel terpadu.',
                'description_en' => 'Culinary hubs, modern canteens, institutional catering, and integrated retail outlets.',
                'sort_order' => 3,
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
