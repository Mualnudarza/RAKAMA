<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

final class PartnershipStructureSeeder extends Seeder
{
    public function run(): void
    {
        $contentSections = [
            'intro' => [
                'eyebrow_id' => 'KEMITRAAN STRATEGIS RAKAMA',
                'eyebrow_en' => 'RAKAMA STRATEGIC PARTNERSHIPS',
                'title_id' => 'Kemitraan',
                'title_en' => 'Partnership',
                'description_id' => 'RAKAMA menjalin kerja sama terukur bersama pelaku industri, investor, penyedia layanan, dan institusi riset. Setiap kemitraan dijalankan berdasarkan kejelasan manfaat ekonomi, kepatuhan hukum, serta standar pengawasan yang transparan.',
                'description_en' => 'RAKAMA establishes structured partnerships with industry operators, investors, service providers, and research institutions. Every collaboration is governed by clear economic value, legal compliance, and transparent oversight standards.',
            ],
            'schemes' => [
                [
                    'icon' => 'briefcase',
                    'title_id' => 'Kerja Sama Operasional',
                    'title_en' => 'Operational Cooperation',
                    'description_id' => 'Pengelolaan bersama unit layanan atau fasilitas eksisting dengan pembagian peran operasional, target mutu, dan pelaporan kinerja yang disepakati.',
                    'description_en' => 'Joint operation of existing service units or facilities with clearly defined operational roles, service quality targets, and performance reporting.',
                    'scope_id' => [
                        'Pengelolaan fasilitas, ritel, dan layanan pendukung secara terjadwal',
                        'Skema bagi hasil berbasis kinerja dan indikator layanan (SLA)',
                    ],
                    'scope_en' => [
                        'Structured management of facilities, retail, and support services',
                        'Performance-linked revenue sharing governed by service level targets',
                    ],
                ],
                [
                    'icon' => 'trending-up',
                    'title_id' => 'Investasi & Pengembangan Aset',
                    'title_en' => 'Investment & Asset Development',
                    'description_id' => 'Optimalisasi aset produktif dan pembiayaan pengembangan infrastruktur baru melalui skema investasi jangka menengah hingga panjang yang teruji.',
                    'description_en' => 'Optimization of productive assets and financing of new infrastructure through vetted medium- to long-term investment structures.',
                    'scope_id' => [
                        'Renovasi, ekspansi, atau pembangunan sarana komersial terpadu',
                        'Struktur pembiayaan bersama dengan perlindungan hukum dan mitigasi risiko',
                    ],
                    'scope_en' => [
                        'Renovation, expansion, or construction of integrated commercial assets',
                        'Co-investment structures backed by legal safeguards and risk controls',
                    ],
                ],
                [
                    'icon' => 'users',
                    'title_id' => 'Sinergi Riset & Industri',
                    'title_en' => 'Research & Industry Synergy',
                    'description_id' => 'Kolaborasi pengembangan produk, pengujian mutu, pelatihan kompetensi, serta penerapan hasil riset ke dalam layanan komersial yang relevan.',
                    'description_en' => 'Collaborative product development, quality testing, competency training, and commercialization of applied research outcomes.',
                    'scope_id' => [
                        'Hilirisasi inovasi terapan menuju produk dan layanan siap pasar',
                        'Program pelatihan bersama, konsultasi teknis, dan berbagi keahlian',
                    ],
                    'scope_en' => [
                        'Translating applied innovations into market-ready products and services',
                        'Joint training programs, technical advisory, and shared expertise',
                    ],
                ],
            ],
            'steps' => [
                [
                    'number' => '01',
                    'title_id' => 'Penjajakan & Surat Minat',
                    'title_en' => 'Initial Inquiry & Letter of Intent',
                    'description_id' => 'Calon mitra menyampaikan profil organisasi, ruang lingkup kerja sama yang diusulkan, serta surat minat awal melalui kanal resmi RAKAMA.',
                    'description_en' => 'Prospective partners submit an organizational profile, proposed cooperation scope, and initial letter of intent through official channels.',
                ],
                [
                    'number' => '02',
                    'title_id' => 'Kajian Kelayakan & Uji Tuntas',
                    'title_en' => 'Feasibility Review & Due Diligence',
                    'description_id' => 'Tim terkait mengevaluasi kesesuaian strategis, kelayakan finansial, kapasitas teknis, serta aspek hukum dan kepatuhan calon mitra.',
                    'description_en' => 'Assigned teams evaluate strategic alignment, financial viability, technical capability, and legal compliance of the proposed partner.',
                ],
                [
                    'number' => '03',
                    'title_id' => 'Penyusunan Perjanjian Kerja Sama',
                    'title_en' => 'Cooperation Agreement Drafting',
                    'description_id' => 'Para pihak menyelaraskan hak, kewajiban, target kinerja, dan mitigasi risiko sebelum menandatangani perjanjian kerja sama resmi.',
                    'description_en' => 'Both parties align on rights, obligations, performance targets, and risk mitigation prior to signing the formal cooperation agreement.',
                ],
                [
                    'number' => '04',
                    'title_id' => 'Pelaksanaan & Evaluasi Berkala',
                    'title_en' => 'Execution & Periodic Review',
                    'description_id' => 'Implementasi dijalankan sesuai rencana kerja dengan pemantauan indikator kinerja serta rekonsiliasi laporan secara berkala.',
                    'description_en' => 'Execution proceeds under the agreed workplan with ongoing KPI monitoring and scheduled performance and financial reviews.',
                ],
            ],
            'readiness' => [
                'title_id' => 'Kesiapan Calon Mitra',
                'title_en' => 'Partner Readiness',
                'description_id' => 'Untuk mempercepat proses penelaahan, calon mitra disarankan menyiapkan empat dokumen dasar berikut sebelum tahap pembahasan teknis.',
                'description_en' => 'To streamline the initial review, prospective partners are encouraged to prepare these four core documents prior to technical discussions.',
                'items' => [
                    [
                        'title_id' => 'Profil Perusahaan & Legalitas',
                        'title_en' => 'Company Profile & Legal Standing',
                        'description_id' => 'Akta pendirian, izin usaha aktif, NPWP, struktur pengurus, serta portofolio pengalaman relevan dalam lima tahun terakhir.',
                        'description_en' => 'Incorporation deed, active business licenses, tax registration, governance structure, and relevant track record from the past five years.',
                    ],
                    [
                        'title_id' => 'Proposal Nilai & Model Bisnis',
                        'title_en' => 'Value Proposition & Business Model',
                        'description_id' => 'Uraian singkat peluang pasar, skema kerja sama yang diusulkan, pembagian peran, dan keunggulan kompetitif yang ditawarkan.',
                        'description_en' => 'Concise overview of market demand, proposed cooperation model, role allocation, and competitive advantages brought to the partnership.',
                    ],
                    [
                        'title_id' => 'Rencana Keuangan & Mitigasi Risiko',
                        'title_en' => 'Financial Plan & Risk Mitigation',
                        'description_id' => 'Proyeksi arus kas, estimasi kebutuhan modal, mekanisme bagi hasil, serta rencana penanganan risiko operasional utama.',
                        'description_en' => 'Cashflow projections, capital requirements, revenue-sharing mechanics, and mitigation plans for key operational risks.',
                    ],
                    [
                        'title_id' => 'Komitmen Kepatuhan & Mutu',
                        'title_en' => 'Compliance & Quality Commitment',
                        'description_id' => 'Pernyataan kepatuhan terhadap regulasi usaha, standar keselamatan kerja, integritas tata kelola, dan layanan berkelanjutan.',
                        'description_en' => 'Commitment to regulatory compliance, workplace safety standards, governance integrity, and sustainable service delivery.',
                    ],
                ],
            ],
            'cta' => [
                'title_id' => 'Siap Memulai Diskusi Kemitraan?',
                'title_en' => 'Ready to Start a Partnership Discussion?',
                'subtitle_id' => 'Sampaikan ringkasan rencana kerja sama Anda melalui tim kemitraan RAKAMA untuk menjadwalkan sesi penjajakan awal.',
                'subtitle_en' => 'Share a summary of your proposed collaboration with the RAKAMA partnership team to schedule an initial exploratory session.',
                'button_id' => 'Ajukan Penjajakan',
                'button_en' => 'Submit Inquiry',
            ],
        ];

        Page::query()->updateOrCreate(
            ['slug' => 'kemitraan'],
            [
                'template' => 'standard',
                'title_id' => 'Kemitraan',
                'title_en' => 'Partnership',
                'subtitle_id' => 'Skema kerja sama usaha, pengembangan aset, dan sinergi industri bersama RAKAMA.',
                'subtitle_en' => 'Business cooperation, asset development, and industry synergy schemes with RAKAMA.',
                'excerpt_id' => 'Panduan ringkas mengenai skema kemitraan, tahapan pengajuan, kesiapan calon mitra, dan ekosistem mitra terhubung RAKAMA.',
                'excerpt_en' => 'Executive overview of RAKAMA partnership schemes, submission workflow, partner readiness, and connected partner ecosystem.',
                'body_id' => '<p>RAKAMA membuka peluang kemitraan strategis berbasis tata kelola transparan, kepatuhan hukum, dan nilai tambah jangka panjang. Hubungi tim kami melalui halaman Hubungi Kami untuk memulai penjajakan.</p>',
                'body_en' => '<p>RAKAMA welcomes strategic partnerships grounded in transparent governance, legal compliance, and long-term value creation. Reach our team via the Contact Us page to initiate an inquiry.</p>',
                'content_sections' => $contentSections,
                'hero_image' => '/images/partnership/hero-partnership.svg',
                'meta_title_id' => 'Kemitraan - RAKAMA',
                'meta_title_en' => 'Partnership - RAKAMA',
                'meta_description_id' => 'Panduan skema kemitraan operasional, investasi pengembangan aset, sinergi riset industri, dan alur kerja sama RAKAMA.',
                'meta_description_en' => 'Guide to operational cooperation, asset investment, research-industry synergy, and partnership workflows at RAKAMA.',
                'is_published' => true,
                'sort_order' => 12,
            ]
        );
    }
}
