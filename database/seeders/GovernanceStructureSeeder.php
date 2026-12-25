<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\GovernanceItem;
use App\Models\Page;
use Illuminate\Database\Seeder;

final class GovernanceStructureSeeder extends Seeder
{
    public function run(): void
    {
        $contentSections = [
            'intro' => [
                'eyebrow_id' => 'MEWUJUDKAN TATA KELOLA USAHA YANG PROFESIONAL',
                'eyebrow_en' => 'BUILDING PROFESSIONAL ENTERPRISE GOVERNANCE',
                'title_id' => 'Tata Kelola & Laporan',
                'title_en' => 'Governance & Reports',
                'description_id' => 'Halaman ini menghimpun arah rencana strategis, standar operasional prosedur (SOP), ringkasan laporan keuangan, serta kontribusi penerimaan bukan pajak (PNBP) RAKAMA dalam satu acuan terbuka. Setiap dokumen disusun sebagai panduan kerja terukur bagi unit usaha, mitra, dan pemangku kepentingan.',
                'description_en' => 'This page consolidates RAKAMA strategic plans, standard operating procedures (SOPs), financial report summaries, and non-tax revenue (PNBP) contributions in one open reference. Each document serves as a measurable guide for business units, partners, and stakeholders.',
            ],
            'strategic_plan' => [
                'title_id' => 'Rencana Strategis',
                'title_en' => 'Strategic Plan',
                'intro_id' => 'Arah kerja lima tahun difokuskan pada empat sasaran utama yang dievaluasi secara berkala melalui rapat tinjauan manajemen.',
                'intro_en' => 'Our five-year direction focuses on four primary objectives reviewed regularly through management oversight meetings.',
                'items' => [
                    [
                        'number' => '01',
                        'title_id' => 'Standarisasi Tata Kelola & Kepatuhan',
                        'title_en' => 'Governance & Compliance Standardization',
                        'description_id' => 'Penyatuan prosedur administrasi, keuangan, pengadaan, dan pelaporan risiko pada seluruh unit usaha agar setiap keputusan mudah ditelusuri dan diaudit.',
                        'description_en' => 'Unifying administrative, financial, procurement, and risk-reporting procedures across all units so every decision remains traceable and auditable.',
                    ],
                    [
                        'number' => '02',
                        'title_id' => 'Optimalisasi Aset & Diversifikasi Pendapatan',
                        'title_en' => 'Asset Optimization & Revenue Diversification',
                        'description_id' => 'Peningkatan produktivitas sarana fisik dan perluasan layanan bernilai tambah di sektor perhotelan, kesehatan, pendidikan, serta ritel institusional.',
                        'description_en' => 'Raising physical asset productivity and expanding value-added services across hospitality, healthcare, education, and institutional retail.',
                    ],
                    [
                        'number' => '03',
                        'title_id' => 'Digitalisasi Proses & Layanan Mitra',
                        'title_en' => 'Process & Partner Service Digitalization',
                        'description_id' => 'Integrasi kanal persuratan, pemantauan arus kas, dan layanan pengaduan pelanggan untuk mempercepat waktu tanggap serta menjaga akurasi data.',
                        'description_en' => 'Integrating correspondence channels, cashflow monitoring, and partner feedback services to shorten turnaround times and keep data accurate.',
                    ],
                    [
                        'number' => '04',
                        'title_id' => 'Keberlanjutan & Dampak Institusional',
                        'title_en' => 'Sustainability & Institutional Impact',
                        'description_id' => 'Penguatan kontribusi PNBP yang konsisten sekaligus penerapan efisiensi energi, pengelolaan limbah, dan pemberdayaan mitra lokal.',
                        'description_en' => 'Strengthening consistent PNBP contributions alongside energy efficiency, responsible waste handling, and local partner empowerment.',
                    ],
                ],
            ],
            'sop' => [
                'title_id' => 'Standar Operasional Prosedur',
                'title_en' => 'Standard Operating Procedures',
                'intro_id' => 'Pilih lembar pratinjau ukuran A4 untuk melihat ringkasan alur kerja eksternal secara jelas, atau buka langsung berkas SOP internal berformat PDF.',
                'intro_en' => 'Select any A4 preview sheet to inspect the external workflow summary in detail, or open the internal SOP PDF file directly.',
                'items' => [
                    [
                        'code' => 'SOP-ADM-01',
                        'title_id' => 'Layanan Administrasi & Persuratan',
                        'title_en' => 'Administrative & Correspondence Services',
                        'unit_id' => 'Sekretariat & Tata Usaha',
                        'unit_en' => 'Secretariat & Administration',
                        'image' => '/images/governance/sop-a4-1.svg',
                        'pdf_url' => '/storage/documents/rakama-company-profile.pdf',
                    ],
                    [
                        'code' => 'SOP-KEU-02',
                        'title_id' => 'Pengajuan Dana & Pelaporan SPJ',
                        'title_en' => 'Fund Disbursement & Accountability Reporting',
                        'unit_id' => 'Divisi Keuangan & Akuntansi',
                        'unit_en' => 'Finance & Accounting Division',
                        'image' => '/images/governance/sop-a4-2.svg',
                        'pdf_url' => '/storage/documents/rakama-company-profile.pdf',
                    ],
                    [
                        'code' => 'SOP-PGD-03',
                        'title_id' => 'Pengadaan Barang & Jasa',
                        'title_en' => 'Procurement of Goods & Services',
                        'unit_id' => 'Unit Layanan Pengadaan',
                        'unit_en' => 'Procurement Services Unit',
                        'image' => '/images/governance/sop-a4-3.svg',
                        'pdf_url' => '/storage/documents/rakama-company-profile.pdf',
                    ],
                    [
                        'code' => 'SOP-LYN-04',
                        'title_id' => 'Penanganan Pengaduan & Mitra',
                        'title_en' => 'Partner & Complaint Handling',
                        'unit_id' => 'Divisi Layanan & Kemitraan',
                        'unit_en' => 'Services & Partnership Division',
                        'image' => '/images/governance/sop-a4-4.svg',
                        'pdf_url' => '/storage/documents/rakama-company-profile.pdf',
                    ],
                ],
            ],
            'financial_reports' => [
                'title_id' => 'Laporan Keuangan',
                'title_en' => 'Financial Reports',
                'intro_id' => 'Ringkasan publikasi laporan keuangan konsolidasi unit usaha dan status hasil reviu auditor independen.',
                'intro_en' => 'Published summaries of consolidated business unit financial statements and independent audit review statuses.',
                'items' => [
                    [
                        'period' => '2025',
                        'title_id' => 'Laporan Keuangan Konsolidasi Tahunan 2025',
                        'title_en' => 'Annual Consolidated Financial Report 2025',
                        'audit_status_id' => 'Wajar Tanpa Pengecualian',
                        'audit_status_en' => 'Unqualified Opinion',
                        'pdf_url' => '/storage/documents/rakama-company-profile.pdf',
                    ],
                    [
                        'period' => '2024',
                        'title_id' => 'Laporan Keuangan Konsolidasi Tahunan 2024',
                        'title_en' => 'Annual Consolidated Financial Report 2024',
                        'audit_status_id' => 'Wajar Tanpa Pengecualian',
                        'audit_status_en' => 'Unqualified Opinion',
                        'pdf_url' => '/storage/documents/rakama-company-profile.pdf',
                    ],
                    [
                        'period' => '2023',
                        'title_id' => 'Laporan Keuangan Konsolidasi Tahunan 2023',
                        'title_en' => 'Annual Consolidated Financial Report 2023',
                        'audit_status_id' => 'Wajar Tanpa Pengecualian',
                        'audit_status_en' => 'Unqualified Opinion',
                        'pdf_url' => '/storage/documents/rakama-company-profile.pdf',
                    ],
                    [
                        'period' => 'SM I 2026',
                        'title_id' => 'Ikhtisar Kinerja Keuangan Semester I 2026',
                        'title_en' => 'Financial Performance Summary First Half 2026',
                        'audit_status_id' => 'Reviu Internal Selesai',
                        'audit_status_en' => 'Internal Review Complete',
                        'pdf_url' => '/storage/documents/rakama-company-profile.pdf',
                    ],
                ],
            ],
            'pnbp_contribution' => [
                'title_id' => 'Kontribusi PNBP',
                'title_en' => 'Non-Tax Revenue (PNBP) Contribution',
                'description_id' => 'Surplus bersih dari pengelolaan unit usaha berbadan hukum dan non-badan hukum disetorkan sebagai Penerimaan Negara Bukan Pajak (PNBP) guna memperkuat kemandirian pembiayaan operasional, pemeliharaan sarana bersama, serta peningkatan mutu layanan publik institusi.',
                'description_en' => 'Net surpluses generated across legal and non-legal business units are remitted as Non-Tax State Revenue (PNBP) to reinforce operational funding resilience, shared facility maintenance, and public service quality.',
                'metrics' => [
                    [
                        'value' => '100%',
                        'label_id' => 'Ketepatan waktu penyetoran PNBP ke kas institusi',
                        'label_en' => 'On-time PNBP remittance to institutional treasury',
                    ],
                    [
                        'value' => '15+',
                        'label_id' => 'Unit usaha aktif berkontribusi dalam ekosistem pendapatan',
                        'label_en' => 'Active business units contributing to the revenue ecosystem',
                    ],
                    [
                        'value' => '4x',
                        'label_id' => 'Evaluasi kinerja dan rekonsiliasi fiskal per tahun',
                        'label_en' => 'Performance reviews and fiscal reconciliations per year',
                    ],
                ],
            ],
        ];

        Page::query()->updateOrCreate(
            ['slug' => 'tata-kelola'],
            [
                'template' => 'governance',
                'title_id' => 'Tata Kelola & Laporan',
                'title_en' => 'Governance & Reports',
                'subtitle_id' => 'Rencana strategis, standar operasional prosedur, laporan keuangan, dan kontribusi PNBP RAKAMA.',
                'subtitle_en' => 'Strategic plan, standard operating procedures, financial reports, and PNBP contributions of RAKAMA.',
                'excerpt_id' => 'Pusat rujukan terpadu mengenai perencanaan strategis, SOP layanan, publikasi keuangan, dan kontribusi PNBP RAKAMA.',
                'excerpt_en' => 'Integrated reference hub covering strategic planning, service SOPs, financial publications, and PNBP contributions of RAKAMA.',
                'body_id' => '<p>Pusat rujukan terpadu tata kelola dan laporan kinerja RAKAMA.</p>',
                'body_en' => '<p>Integrated governance and performance reporting reference for RAKAMA.</p>',
                'content_sections' => $contentSections,
                'hero_image' => '/images/governance/hero-governance.svg',
                'meta_title_id' => 'Tata Kelola & Laporan - RAKAMA',
                'meta_title_en' => 'Governance & Reports - RAKAMA',
                'meta_description_id' => 'Pusat rujukan terpadu mengenai rencana strategis, standar operasional prosedur (SOP), laporan keuangan, dan kontribusi PNBP RAKAMA.',
                'meta_description_en' => 'Integrated reference hub covering strategic plan, standard operating procedures (SOPs), financial reports, and PNBP contributions of RAKAMA.',
                'is_published' => true,
                'sort_order' => 3,
            ]
        );

        foreach ($contentSections['strategic_plan']['items'] as $index => $item) {
            GovernanceItem::query()->updateOrCreate(
                [
                    'type' => GovernanceItem::TYPE_STRATEGIC_PLAN,
                    'code' => $item['number'],
                ],
                [
                    'title_id' => $item['title_id'],
                    'title_en' => $item['title_en'],
                    'description_id' => $item['description_id'],
                    'description_en' => $item['description_en'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        foreach ($contentSections['sop']['items'] as $index => $item) {
            GovernanceItem::query()->updateOrCreate(
                [
                    'type' => GovernanceItem::TYPE_SOP,
                    'code' => $item['code'],
                ],
                [
                    'title_id' => $item['title_id'],
                    'title_en' => $item['title_en'],
                    'subtitle_id' => $item['unit_id'],
                    'subtitle_en' => $item['unit_en'],
                    'image_path' => $item['image'],
                    'file_path' => $item['pdf_url'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        foreach ($contentSections['financial_reports']['items'] as $index => $item) {
            GovernanceItem::query()->updateOrCreate(
                [
                    'type' => GovernanceItem::TYPE_FINANCIAL_REPORT,
                    'period' => $item['period'],
                ],
                [
                    'title_id' => $item['title_id'],
                    'title_en' => $item['title_en'],
                    'subtitle_id' => $item['audit_status_id'],
                    'subtitle_en' => $item['audit_status_en'],
                    'file_path' => $item['pdf_url'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        foreach ($contentSections['pnbp_contribution']['metrics'] as $index => $metric) {
            GovernanceItem::query()->updateOrCreate(
                [
                    'type' => GovernanceItem::TYPE_PNBP_METRIC,
                    'value_text' => $metric['value'],
                    'sort_order' => $index + 1,
                ],
                [
                    'description_id' => $metric['label_id'],
                    'description_en' => $metric['label_en'],
                    'is_active' => true,
                ]
            );
        }
    }
}
