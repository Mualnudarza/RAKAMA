<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

final class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'image_path' => '/images/seed/hero-1.svg',
                'title_id' => 'Mengelola Usaha Strategis dengan Tata Kelola Profesional',
                'title_en' => 'Managing Strategic Enterprises with Professional Governance',
                'subtitle_id' => 'RAKAMA mengintegrasikan portofolio unit usaha lintas sektor guna memperkuat kemandirian institusi dan menghadirkan layanan publik berkualitas.',
                'subtitle_en' => 'RAKAMA integrates a multi-sector portfolio of business units to strengthen institutional resilience and deliver high-quality public services.',
                'cta_label_id' => 'Jelajahi Unit Usaha',
                'cta_label_en' => 'Explore Business Units',
                'cta_url' => '/unit-usaha',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'image_path' => '/images/seed/hero-2.svg',
                'title_id' => 'Transparansi, Akuntabilitas, dan Nilai Tambah Berkelanjutan',
                'title_en' => 'Transparency, Accountability, and Sustainable Value',
                'subtitle_id' => 'Standar operasional terpadu dan pelaporan keuangan berkala memastikan setiap lini usaha berjalan bersih, terukur, dan patuh regulasi.',
                'subtitle_en' => 'Unified operating procedures and regular financial reporting ensure every business line operates cleanly, measurably, and in full compliance.',
                'cta_label_id' => 'Pelajari Profil Kami',
                'cta_label_en' => 'Learn About Us',
                'cta_url' => '/profil',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'image_path' => '/images/seed/hero-3.svg',
                'title_id' => 'Kolaborasi Ekosistem untuk Masa Depan Berkelanjutan',
                'title_en' => 'Ecosystem Collaboration for a Sustainable Future',
                'subtitle_id' => 'Membuka kemitraan strategis dengan industri, komunitas, dan pemangku kepentingan untuk memperluas dampak sosial dan inovasi layanan.',
                'cta_label_id' => 'Ajukan Kemitraan',
                'cta_label_en' => 'Start a Partnership',
                'subtitle_en' => 'Opening strategic partnerships with industry, communities, and stakeholders to expand social impact and service innovation.',
                'cta_url' => '/hubungi-kami',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->updateOrCreate(
                ['sort_order' => $slide['sort_order']],
                $slide
            );
        }
    }
}
