<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Page;
use Illuminate\Database\Seeder;

final class FacilitiesStructureSeeder extends Seeder
{
    public function run(): void
    {
        $contentSections = [
            'intro_paragraphs' => [
                'id' => [
                    'RAKAMA mengelola portofolio sarana dan prasarana terpadu yang dirancang untuk menopang operasional unit usaha, layanan publik, dan kegiatan kolaborasi lintas sektor secara optimal.',
                    'Seluruh aset fisik mulai dari fasilitas produksi, pusat pendidikan terapan, sarana kesehatan, hingga ruang komersial dirawat berdasarkan standar keselamatan, efisiensi energi, dan tata kelola yang transparan.',
                    'Pendekatan pengelolaan aset terencana ini memastikan setiap infrastruktur memberikan nilai ekonomi berkelanjutan sekaligus pengalaman layanan yang andal bagi mitra dan masyarakat.',
                ],
                'en' => [
                    'RAKAMA oversees an integrated portfolio of facilities and infrastructure engineered to support business unit operations, public services, and cross-sector collaboration.',
                    'Every physical asset—from production hubs and applied education centers to healthcare clinics and commercial spaces—is maintained under strict safety, energy-efficiency, and transparent governance standards.',
                    'This disciplined stewardship ensures institutional infrastructure delivers lasting economic value alongside dependable service experiences for partners and the public.',
                ],
            ],
            'highlights' => [
                [
                    'id' => '15+ Unit Usaha Dikelola',
                    'en' => '15+ Managed Business Units',
                ],
                [
                    'id' => 'Puluhan Aset Strategis',
                    'en' => 'Dozens of Strategic Assets',
                ],
                [
                    'id' => '4+ Sektor Utama',
                    'en' => '4+ Core Sectors',
                ],
            ],
            'facilities' => [
                [
                    'badge_location_id' => 'Kawasan Industri Terpadu',
                    'badge_location_en' => 'Integrated Industrial Zone',
                    'badge_category_id' => 'Manufaktur & Produksi',
                    'badge_category_en' => 'Manufacturing & Production',
                    'title_id' => 'Fasilitas Manufaktur & Produksi',
                    'title_en' => 'Manufacturing & Production',
                    'description_id' => 'Unit fasilitas produksi modern yang mendukung pengolahan produk bernilai tambah, perakitan skala menengah, serta pengendalian mutu terstandar dengan rantai pasok terintegrasi untuk memenuhi kebutuhan institusi dan pasar nasional.',
                    'description_en' => 'Modern production facilities supporting value-added processing, mid-scale assembly, and standardized quality assurance backed by an integrated supply chain serving institutional and national demand.',
                    'features' => [
                        [
                            'icon' => 'shield-check',
                            'label_id' => 'Standar Keselamatan & Mutu Teruji',
                            'label_en' => 'Certified Safety & Quality Standards',
                        ],
                        [
                            'icon' => 'layers',
                            'label_id' => 'Kapasitas Lini Produksi Fleksibel',
                            'label_en' => 'Flexible Production Line Capacity',
                        ],
                        [
                            'icon' => 'trending-up',
                            'label_id' => 'Integrasi Rantai Pasok Terukur',
                            'label_en' => 'Measured Supply Chain Integration',
                        ],
                        [
                            'icon' => 'leaf',
                            'label_id' => 'Efisiensi Energi & Pengolahan Limbah',
                            'label_en' => 'Energy Efficiency & Waste Controls',
                        ],
                    ],
                    'images' => [
                        '/images/facilities/fac-1-1.svg',
                        '/images/facilities/fac-1-2.svg',
                        '/images/facilities/fac-1-3.svg',
                        '/images/facilities/fac-1-4.svg',
                    ],
                ],
                [
                    'badge_location_id' => 'Kompleks Pengembangan Utama',
                    'badge_location_en' => 'Main Development Complex',
                    'badge_category_id' => 'Pendidikan & SDM',
                    'badge_category_en' => 'Education & Talent',
                    'title_id' => 'Fasilitas Pendidikan & Pengembangan SDM',
                    'title_en' => 'Education & Talent Development',
                    'description_id' => 'Ruang pelatihan, auditorium, laboratorium komputer, dan pusat sertifikasi yang dirancang untuk mendorong peningkatan kompetensi profesional, lokakarya industri, serta kolaborasi pembelajaran sepanjang hayat.',
                    'description_en' => 'Training suites, auditoriums, digital labs, and certification hubs built to accelerate professional upskilling, industry workshops, and lifelong learning collaboration.',
                    'features' => [
                        [
                            'icon' => 'building-2',
                            'label_id' => 'Ruang Kelas & Auditorium Modern',
                            'label_en' => 'Modern Classrooms & Auditoriums',
                        ],
                        [
                            'icon' => 'award',
                            'label_id' => 'Pusat Uji & Sertifikasi Profesi',
                            'label_en' => 'Professional Testing & Certification',
                        ],
                        [
                            'icon' => 'target',
                            'label_id' => 'Kurikulum Terapan Berbasis Industri',
                            'label_en' => 'Industry-Aligned Applied Programs',
                        ],
                        [
                            'icon' => 'sparkles',
                            'label_id' => 'Perangkat Pembelajaran Digital Terpadu',
                            'label_en' => 'Integrated Digital Learning Systems',
                        ],
                    ],
                    'images' => [
                        '/images/facilities/fac-2-1.svg',
                        '/images/facilities/fac-2-2.svg',
                        '/images/facilities/fac-2-3.svg',
                        '/images/facilities/fac-2-4.svg',
                    ],
                ],
                [
                    'badge_location_id' => 'Koridor Layanan Publik',
                    'badge_location_en' => 'Public Service Corridor',
                    'badge_category_id' => 'Kesehatan & Laboratorium',
                    'badge_category_en' => 'Healthcare & Laboratory',
                    'title_id' => 'Layanan Kesehatan & Laboratorium Terpadu',
                    'title_en' => 'Healthcare & Integrated Laboratory',
                    'description_id' => 'Sarana klinik layanan kesehatan primer, poliklinik spesialis, dan laboratorium pengujian berstandar higienis tinggi yang melayani masyarakat luas serta mendukung pemeriksaan mutu lintas sektor.',
                    'description_en' => 'Primary care clinics, specialist outpatient units, and high-hygiene testing laboratories serving the wider community while supporting cross-sector quality verification.',
                    'features' => [
                        [
                            'icon' => 'check-circle',
                            'label_id' => 'Protokol Higienitas & Akreditasi Ketat',
                            'label_en' => 'Strict Hygiene & Accreditation',
                        ],
                        [
                            'icon' => 'eye',
                            'label_id' => 'Peralatan Diagnostik Presisi Tinggi',
                            'label_en' => 'High-Precision Diagnostic Tools',
                        ],
                        [
                            'icon' => 'zap',
                            'label_id' => 'Layanan Cepat & Terjadwal Digital',
                            'label_en' => 'Rapid Digital-Scheduled Care',
                        ],
                        [
                            'icon' => 'shield-check',
                            'label_id' => 'Kerahasiaan Data Medis Terjamin',
                            'label_en' => 'Protected Medical Data Privacy',
                        ],
                    ],
                    'images' => [
                        '/images/facilities/fac-3-1.svg',
                        '/images/facilities/fac-3-2.svg',
                        '/images/facilities/fac-3-3.svg',
                        '/images/facilities/fac-3-4.svg',
                    ],
                ],
                [
                    'badge_location_id' => 'Sentra Bisnis & Konvensi',
                    'badge_location_en' => 'Business & Convention Hub',
                    'badge_category_id' => 'Perhotelan & Komersial',
                    'badge_category_en' => 'Hospitality & Commercial',
                    'title_id' => 'Akomodasi, Perhotelan & Area Komersial',
                    'title_en' => 'Hospitality & Commercial Area',
                    'description_id' => 'Ekosistem penginapan representatif, ruang konvensi fleksibel, fasilitas kuliner, dan area ritel strategis yang menunjang kegiatan bisnis, konferensi nasional, serta kenyamanan tamu institusi.',
                    'description_en' => 'A cohesive hospitality ecosystem featuring guest accommodations, flexible convention halls, culinary outlets, and strategic retail spaces built for business travel and national conferences.',
                    'features' => [
                        [
                            'icon' => 'compass',
                            'label_id' => 'Lokasi Strategis & Akses Mudah',
                            'label_en' => 'Strategic & Accessible Location',
                        ],
                        [
                            'icon' => 'building-2',
                            'label_id' => 'Aula Konvensi & Ruang Rapat Eksekutif',
                            'label_en' => 'Convention Hall & Executive Suites',
                        ],
                        [
                            'icon' => 'award',
                            'label_id' => 'Standar Layanan Perhotelan Prima',
                            'label_en' => 'Premier Hospitality Service Standard',
                        ],
                        [
                            'icon' => 'trending-up',
                            'label_id' => 'Potensi Ruang Ritel & Kemitraan Luas',
                            'label_en' => 'Expansive Retail & Partner Spaces',
                        ],
                    ],
                    'images' => [
                        '/images/facilities/fac-4-1.svg',
                        '/images/facilities/fac-4-2.svg',
                        '/images/facilities/fac-4-3.svg',
                        '/images/facilities/fac-4-4.svg',
                    ],
                ],
            ],
        ];

        $page = Page::query()->where('slug', 'sumber-daya-sarana-prasarana')->first();

        if ($page !== null) {
            $page->update([
                // ponytail: 'facilities' belum ada di ENUM pages.template & Page::TEMPLATES; PageController merutekan slug ini ke pages.facilities. Upgrade ke 'facilities' setelah migrasi ENUM ditambahkan.
                'template' => 'standard',
                'hero_image' => '/images/facilities/hero-facilities.svg',
                'content_sections' => $contentSections,
                'is_published' => true,
            ]);
        } else {
            Page::query()->create([
                'slug' => 'sumber-daya-sarana-prasarana',
                // ponytail: 'facilities' belum ada di ENUM pages.template & Page::TEMPLATES; PageController merutekan slug ini ke pages.facilities. Upgrade ke 'facilities' setelah migrasi ENUM ditambahkan.
                'template' => 'standard',
                'title_id' => 'Sumber Daya Sarana & Prasarana',
                'title_en' => 'Facilities & Infrastructure',
                'subtitle_id' => 'Optimalisasi aset fisik, gedung layanan, dan infrastruktur pendukung operasional.',
                'subtitle_en' => 'Optimization of physical assets, service buildings, and operational infrastructure.',
                'excerpt_id' => 'Daftar fasilitas strategis yang dikelola untuk mendukung kegiatan bisnis, konvensi, kesehatan, dan pendidikan.',
                'excerpt_en' => 'Overview of strategic facilities managed to support business, convention, healthcare, and education services.',
                'content_sections' => $contentSections,
                'hero_image' => '/images/facilities/hero-facilities.svg',
                'meta_title_id' => 'Sumber Daya Sarana & Prasarana - RAKAMA',
                'meta_title_en' => 'Facilities & Infrastructure - RAKAMA',
                'meta_description_id' => 'Daftar fasilitas strategis yang dikelola untuk mendukung kegiatan bisnis, konvensi, kesehatan, dan pendidikan.',
                'meta_description_en' => 'Overview of strategic facilities managed to support business, convention, healthcare, and education services.',
                'is_published' => true,
                'sort_order' => 5,
            ]);
        }

        foreach ($contentSections['facilities'] as $index => $facility) {
            Facility::query()->updateOrCreate(
                ['title_id' => $facility['title_id']],
                [
                    'badge_location_id' => $facility['badge_location_id'],
                    'badge_location_en' => $facility['badge_location_en'],
                    'badge_category_id' => $facility['badge_category_id'],
                    'badge_category_en' => $facility['badge_category_en'],
                    'title_en' => $facility['title_en'],
                    'description_id' => $facility['description_id'],
                    'description_en' => $facility['description_en'],
                    'features' => $facility['features'],
                    'images' => $facility['images'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
