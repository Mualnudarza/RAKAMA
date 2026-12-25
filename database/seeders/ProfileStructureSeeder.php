<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Executive;
use App\Models\Page;
use App\Models\ProfileMilestone;
use Illuminate\Database\Seeder;

final class ProfileStructureSeeder extends Seeder
{
    public function run(): void
    {
        $contentSections = [
            'intro_quote' => [
                'id' => 'Mengelola portofolio usaha strategis dengan tata kelola yang bersih, adaptif, dan akuntabel untuk menciptakan kemandirian finansial serta dampak nyata bagi masyarakat.',
                'en' => 'Stewarding a strategic enterprise portfolio through clean, adaptive, and accountable governance to build financial resilience and measurable value for society.',
            ],
            'alternating_blocks' => [
                [
                    'id' => 'kedudukan',
                    'image' => '/images/profile/block-kedudukan.svg',
                    'title_id' => 'Kedudukan',
                    'title_en' => 'Institutional Position',
                    'paragraphs_id' => [
                        'RAKAMA berkedudukan sebagai badan pengelola usaha terpadu yang bertanggung jawab langsung kepada pimpinan institusi dalam mengoordinasikan, mengembangkan, dan mengawasi seluruh unit bisnis strategis.',
                        'Dengan mandat operasional yang jelas, RAKAMA menjembatani pemanfaatan aset produktif, kompetensi sumber daya manusia, dan peluang pasar menjadi layanan profesional yang memberikan nilai ekonomi berkelanjutan.',
                    ],
                    'paragraphs_en' => [
                        'RAKAMA stands as the integrated enterprise management body reporting directly to institutional leadership, coordinating, expanding, and overseeing all strategic business units.',
                        'Backed by a clear operational mandate, RAKAMA bridges productive assets, skilled talent, and market demand into professional services that sustain long-term economic value.',
                    ],
                ],
                [
                    'id' => 'tugas-pokok-dan-fungsi',
                    'image' => '/images/profile/block-tupoksi.svg',
                    'title_id' => 'Tugas Pokok dan Fungsi',
                    'title_en' => 'Core Duties and Functions',
                    'paragraphs_id' => [
                        'RAKAMA menjalankan fungsi perencanaan bisnis jangka menengah, pembinaan operasional unit usaha, pengendalian mutu layanan, serta pelaporan kinerja keuangan secara berkala dan transparan.',
                        'Selain mengawasi kepatuhan regulasi dan manajemen risiko, RAKAMA memfasilitasi kemitraan strategis lintas sektor, inovasi model bisnis, dan transformasi digital agar setiap unit tetap kompetitif.',
                    ],
                    'paragraphs_en' => [
                        'RAKAMA executes medium-term business planning, operational coaching across business units, service quality assurance, and periodic transparent financial reporting.',
                        'Beyond regulatory compliance and risk oversight, RAKAMA facilitates cross-sector strategic partnerships, business model innovation, and digital transformation to keep every unit competitive.',
                    ],
                ],
                [
                    'id' => 'ruang-lingkup',
                    'image' => '/images/profile/block-ruang-lingkup.svg',
                    'title_id' => 'Ruang Lingkup',
                    'title_en' => 'Scope of Operations',
                    'paragraphs_id' => [
                        'Ruang lingkup pengelolaan RAKAMA mencakup unit usaha berbadan hukum, unit usaha non-badan hukum, serta unit kerja khusus yang bergerak di bidang perhotelan, kesehatan, pendidikan terapan, kuliner, ritel, dan pengelolaan fasilitas.',
                        'Pendekatan portofolio terpadu ini memungkinkan efisiensi pengadaan bersama, berbagi infrastruktur teknologi, dan pemerataan standar layanan prima di seluruh titik interaksi pelanggan.',
                    ],
                    'paragraphs_en' => [
                        'RAKAMA oversees legal-entity enterprises, non-legal entity business units, and special work units spanning hospitality, healthcare, applied education, culinary services, retail, and facility management.',
                        'This unified portfolio approach unlocks shared procurement efficiencies, common digital infrastructure, and consistent service excellence across every customer touchpoint.',
                    ],
                ],
            ],
            'role_section' => [
                'title_id' => 'Peran Strategis & Prinsip Kerja',
                'title_en' => 'Strategic Role & Operating Principles',
                'subtitle_id' => 'Menyelaraskan potensi aset, inovasi layanan, dan disiplin tata kelola dalam satu ekosistem usaha yang saling menguatkan.',
                'subtitle_en' => 'Aligning institutional assets, service innovation, and governance discipline within one mutually reinforcing enterprise ecosystem.',
                'values_heading_id' => 'Tujuh Nilai Dasar Tata Kelola (GIRAFFE)',
                'values_heading_en' => 'Seven Core Governance Values (GIRAFFE)',
                'values_intro_id' => 'Kerangka nilai operasional yang menjadi kompas keputusan harian seluruh pimpinan dan pengelola unit usaha RAKAMA.',
                'values_intro_en' => 'The operational value compass guiding everyday decisions made by leadership and business unit teams across RAKAMA.',
            ],
            'core_values' => [
                [
                    'icon' => 'shield-check',
                    'title_id' => 'Governance',
                    'title_en' => 'Governance',
                    'description_id' => 'Menjunjung tata kelola transparan, patuh regulasi, dan dapat diaudit di setiap lini keputusan bisnis.',
                    'description_en' => 'Upholding transparent, regulation-compliant, and auditable governance across every business decision.',
                ],
                [
                    'icon' => 'sparkles',
                    'title_id' => 'Innovation',
                    'title_en' => 'Innovation',
                    'description_id' => 'Mendorong pembaruan produk, layanan digital, dan proses kerja yang menjawab perubahan kebutuhan pasar.',
                    'description_en' => 'Driving product renewal, digital services, and smarter workflows that respond to evolving market needs.',
                ],
                [
                    'icon' => 'award',
                    'title_id' => 'Reputation',
                    'title_en' => 'Reputation',
                    'description_id' => 'Membangun kepercayaan jangka panjang melalui konsistensi mutu layanan dan etika usaha yang kokoh.',
                    'description_en' => 'Building lasting trust through consistent service quality and unwavering business ethics.',
                ],
                [
                    'icon' => 'zap',
                    'title_id' => 'Agile',
                    'title_en' => 'Agile',
                    'description_id' => 'Merumuskan keputusan cepat, responsif, dan terukur dalam menghadapi dinamika ekonomi serta industri.',
                    'description_en' => 'Making swift, responsive, and measured decisions to navigate economic and industry shifts.',
                ],
                [
                    'icon' => 'target',
                    'title_id' => 'Focused',
                    'title_en' => 'Focused',
                    'description_id' => 'Mengarahkan sumber daya pada prioritas berdampak tinggi dengan indikator kinerja yang jelas.',
                    'description_en' => 'Directing resources toward high-impact priorities backed by clear performance indicators.',
                ],
                [
                    'icon' => 'trending-up',
                    'title_id' => 'Fund',
                    'title_en' => 'Fund',
                    'description_id' => 'Memperkuat kemandirian pendanaan institusi melalui pertumbuhan pendapatan usaha yang sehat.',
                    'description_en' => 'Strengthening institutional financial resilience through healthy and disciplined revenue growth.',
                ],
                [
                    'icon' => 'layers',
                    'title_id' => 'Efficiency',
                    'title_en' => 'Efficiency',
                    'description_id' => 'Mengoptimalkan pemanfaatan aset, biaya operasional, dan sinergi sumber daya lintas unit usaha.',
                    'description_en' => 'Optimizing asset utilization, operating costs, and shared resources across business units.',
                ],
            ],
            'vision' => [
                'label_id' => 'Visi Kami',
                'label_en' => 'Our Vision',
                'text_id' => 'Menjadi badan pengelola usaha yang unggul, berdaya saing tinggi, dan berkelanjutan dalam menciptakan nilai ekonomi serta layanan publik berkualitas.',
                'text_en' => 'To become a premier, competitive, and sustainable enterprise management agency generating lasting economic value and high-quality public services.',
            ],
            'missions' => [
                'label_id' => 'Misi Kami',
                'label_en' => 'Our Mission',
                'items' => [
                    [
                        'icon' => 'building-2',
                        'text_id' => 'Mengembangkan portofolio unit usaha berbasis inovasi dan kebutuhan nyata pemangku kepentingan.',
                        'text_en' => 'Expand an innovation-driven business unit portfolio responsive to real stakeholder needs.',
                    ],
                    [
                        'icon' => 'shield',
                        'text_id' => 'Menerapkan tata kelola perusahaan yang bersih, transparan, akuntabel, dan patuh terhadap regulasi.',
                        'text_en' => 'Enforce clean, transparent, accountable, and regulation-compliant corporate governance.',
                    ],
                    [
                        'icon' => 'users',
                        'text_id' => 'Meningkatkan kapasitas sumber daya manusia yang profesional, adaptif, dan berintegritas tinggi.',
                        'text_en' => 'Strengthen professional, adaptive, and high-integrity human capital across every unit.',
                    ],
                    [
                        'icon' => 'handshake',
                        'text_id' => 'Membangun kemitraan strategis jangka panjang bersama industri, komunitas, dan lembaga mitra.',
                        'text_en' => 'Cultivate long-term strategic partnerships with industry, communities, and institutional allies.',
                    ],
                ],
            ],
            'org_values' => [
                'title_id' => 'Nilai Organisasi',
                'title_en' => 'Organizational Values',
                'intro_id' => 'Enam karakter budaya kerja yang hidup dalam operasional sehari-hari dan menjadi standar interaksi di seluruh unit RAKAMA.',
                'intro_en' => 'Six cultural pillars lived out daily as the shared standard of conduct across every RAKAMA unit.',
                'items' => [
                    [
                        'image' => '/images/profile/value-1.svg',
                        'title_id' => 'Integritas',
                        'title_en' => 'Integrity',
                        'description_id' => 'Berkomitmen pada kejujuran, transparansi data, dan tanggung jawab penuh atas setiap keputusan operasional.',
                        'description_en' => 'Committed to honesty, transparent data, and full accountability in every operational decision.',
                    ],
                    [
                        'image' => '/images/profile/value-2.svg',
                        'title_id' => 'Profesionalisme',
                        'title_en' => 'Professionalism',
                        'description_id' => 'Menghadirkan pelayanan bermutu tinggi berbasis kompetensi, standar baku, dan orientasi solusi.',
                        'description_en' => 'Delivering high-standard services grounded in competence, clear procedures, and solution focus.',
                    ],
                    [
                        'image' => '/images/profile/value-3.svg',
                        'title_id' => 'Kolaborasi',
                        'title_en' => 'Collaboration',
                        'description_id' => 'Mengutamakan sinergi lintas divisi dan kemitraan terbuka untuk memperbesar dampak bersama.',
                        'description_en' => 'Prioritizing cross-division synergy and open partnerships to multiply shared impact.',
                    ],
                    [
                        'image' => '/images/profile/value-4.svg',
                        'title_id' => 'Adaptabilitas',
                        'title_en' => 'Adaptability',
                        'description_id' => 'Siap belajar dan menyesuaikan strategi secara cepat di tengah dinamika teknologi serta pasar.',
                        'description_en' => 'Ready to learn and adjust strategy rapidly amid evolving technology and market dynamics.',
                    ],
                    [
                        'image' => '/images/profile/value-5.svg',
                        'title_id' => 'Akuntabilitas',
                        'title_en' => 'Accountability',
                        'description_id' => 'Mengukur setiap program secara objektif melalui target kinerja, evaluasi berkala, dan pelaporan jujur.',
                        'description_en' => 'Measuring every initiative objectively through clear targets, regular reviews, and honest reporting.',
                    ],
                    [
                        'image' => '/images/profile/value-6.svg',
                        'title_id' => 'Keberlanjutan',
                        'title_en' => 'Sustainability',
                        'description_id' => 'Menyeimbangkan pertumbuhan finansial dengan kepedulian sosial serta efisiensi sumber daya lingkungan.',
                        'description_en' => 'Balancing financial growth with social responsibility and disciplined environmental stewardship.',
                    ],
                ],
            ],
            'director_quote' => [
                'heading_id' => 'Pesan Pimpinan',
                'heading_en' => 'Leadership Message',
                'subheading_id' => 'Arah dan komitmen kepemimpinan dalam menjaga keberlanjutan ekosistem usaha RAKAMA.',
                'subheading_en' => 'Leadership direction and commitment to sustaining the RAKAMA enterprise ecosystem.',
                'quote_id' => 'Keunggulan sebuah badan pengelola usaha tidak hanya diukur dari pertumbuhan pendapatan, tetapi dari seberapa kuat tata kelola, integritas, dan manfaat nyata yang dirasakan oleh pemangku kepentingan setiap hari.',
                'quote_en' => 'The strength of an enterprise management agency is measured not solely by revenue growth, but by the durability of its governance, integrity, and everyday value delivered to stakeholders.',
                'author_name' => 'Dr. Hendra Pratama, M.Si.',
                'author_title_id' => 'Direktur Utama RAKAMA',
                'author_title_en' => 'President Director of RAKAMA',
                'avatar' => '/images/profile/exec-1.svg',
                'background' => '/images/profile/quote-banner.svg',
            ],
        ];

        $profilePage = Page::query()->where('slug', 'profil')->first();

        if ($profilePage !== null) {
            $profilePage->update([
                'hero_image' => '/images/profile/hero-profile.svg',
                'content_sections' => $contentSections,
            ]);
        } else {
            Page::query()->create([
                'slug' => 'profil',
                'template' => 'profile',
                'title_id' => 'Profil RAKAMA',
                'title_en' => 'About RAKAMA',
                'subtitle_id' => 'Mengenal struktur, mandat, visi, misi, dan nilai dasar Badan Pengelola Usaha Terpadu.',
                'subtitle_en' => 'Understanding the structure, mandate, vision, mission, and core values of the Integrated Enterprise Management Agency.',
                'excerpt_id' => 'RAKAMA adalah unit pengelola portofolio usaha yang berfokus pada tata kelola bersih, kemandirian pendanaan, dan pelayanan prima.',
                'excerpt_en' => 'RAKAMA is an enterprise portfolio management body focused on clean governance, financial resilience, and service excellence.',
                'content_sections' => $contentSections,
                'hero_image' => '/images/profile/hero-profile.svg',
                'meta_title_id' => 'Profil RAKAMA - RAKAMA',
                'meta_title_en' => 'About RAKAMA - RAKAMA',
                'meta_description_id' => 'RAKAMA adalah unit pengelola portofolio usaha yang berfokus pada tata kelola bersih, kemandirian pendanaan, dan pelayanan prima.',
                'meta_description_en' => 'RAKAMA is an enterprise portfolio management body focused on clean governance, financial resilience, and service excellence.',
                'is_published' => true,
                'sort_order' => 1,
            ]);
        }

        $executives = [
            [
                'name' => 'Dr. Hendra Pratama, M.Si.',
                'position_id' => 'Direktur Utama',
                'position_en' => 'President Director',
                'bio_id' => implode("\n\n", [
                    'Dr. Hendra Pratama memimpin arah strategis, pengembangan portofolio, dan tata kelola keseluruhan RAKAMA sejak fase transformasi kelembagaan. Beliau memiliki pengalaman lebih dari dua dekade di bidang manajemen strategis, pengembangan aset produktif, dan kemitraan lintas sektor.',
                    'Sebelum menjabat sebagai Direktur Utama, beliau mengoordinasikan sejumlah program restrukturisasi unit usaha layanan publik dan berhasil meningkatkan efisiensi operasional sekaligus memperkuat kepatuhan audit internal di berbagai entitas.',
                    'Fokus kepemimpinan beliau adalah memastikan pertumbuhan pendapatan usaha berjalan beriringan dengan integritas, digitalisasi layanan, serta manfaat sosial jangka panjang bagi institusi dan masyarakat.',
                ]),
                'bio_en' => implode("\n\n", [
                    'Dr. Hendra Pratama leads the strategic direction, portfolio growth, and overall governance of RAKAMA through its institutional transformation phase. He brings over two decades of experience in strategic management, productive asset stewardship, and cross-sector partnerships.',
                    'Prior to serving as President Director, he spearheaded multiple restructuring programs across public-facing service units, improving operational efficiency while strengthening internal audit compliance.',
                    'His leadership centers on ensuring commercial growth advances hand in hand with integrity, digital service modernization, and enduring social impact for stakeholders and the broader community.',
                ]),
                'photo_path' => '/images/profile/exec-1.svg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Rina Kusumawardhani, S.E., M.M.',
                'position_id' => 'Direktur Keuangan & Manajemen Risiko',
                'position_en' => 'Director of Finance & Risk Management',
                'bio_id' => implode("\n\n", [
                    'Rina Kusumawardhani bertanggung jawab atas pengelolaan keuangan konsolidasi, perencanaan anggaran tahunan, pengendalian internal, serta penerapan kerangka manajemen risiko terintegrasi di seluruh unit usaha RAKAMA.',
                    'Dengan latar belakang kuat di bidang akuntansi korporasi dan evaluasi kelayakan investasi, beliau merintis sistem pelaporan keuangan digital yang mempercepat siklus rekonsiliasi dan meningkatkan akurasi pengambilan keputusan direksi.',
                    'Komitmen utama beliau adalah menjaga kesehatan arus kas, transparansi laporan publik, dan ketahanan finansial jangka panjang melalui disiplin alokasi modal yang terukur.',
                ]),
                'bio_en' => implode("\n\n", [
                    'Rina Kusumawardhani oversees consolidated financial stewardship, annual budgeting, internal controls, and the integrated risk management framework across all RAKAMA business units.',
                    'With deep expertise in corporate accounting and investment feasibility, she pioneered a digital financial reporting workflow that accelerates reconciliation cycles and sharpens executive decision-making.',
                    'Her core priority is safeguarding healthy cash flows, transparent public reporting, and long-term financial resilience through disciplined capital allocation.',
                ]),
                'photo_path' => '/images/profile/exec-2.svg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Budi Santoso, S.T., M.T.',
                'position_id' => 'Direktur Operasional & Transformasi Digital',
                'position_en' => 'Director of Operations & Digital Transformation',
                'bio_id' => implode("\n\n", [
                    'Budi Santoso mengawal kinerja operasional harian, pemeliharaan sarana prasarana strategis, serta pelaksanaan peta jalan transformasi digital pada seluruh lini usaha RAKAMA.',
                    'Pengalamannya dalam rekayasa sistem, manajemen rantai pasok, dan otomasi layanan pelanggan mendorong lahirnya berbagai inisiatif efisiensi energi, integrasi kanal pemesanan, dan pemantauan kinerja berbasis data waktu nyata.',
                    'Melalui kolaborasi erat bersama pimpinan unit, beliau memastikan setiap standar operasional prosedur dijalankan secara konsisten guna menghadirkan pengalaman layanan yang cepat, aman, dan andal.',
                ]),
                'bio_en' => implode("\n\n", [
                    'Budi Santoso directs daily operational execution, strategic facility stewardship, and the enterprise digital transformation roadmap across every RAKAMA business line.',
                    'His background in systems engineering, supply chain management, and service automation drives initiatives in energy efficiency, unified booking channels, and real-time operational monitoring.',
                    'Working closely with unit managers, he ensures standard operating procedures are executed consistently to deliver fast, secure, and dependable customer experiences.',
                ]),
                'photo_path' => '/images/profile/exec-3.svg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Nadia Rahmawati, M.Ak.',
                'position_id' => 'Direktur Kemitraan, Tata Kelola & SDM',
                'position_en' => 'Director of Partnerships, Governance & People',
                'bio_id' => implode("\n\n", [
                    'Dr. Nadia Rahmawati membidangi perluasan kemitraan strategis, kepatuhan tata kelola perusahaan, komunikasi publik, serta pengembangan kompetensi sumber daya manusia di lingkungan RAKAMA.',
                    'Beliau aktif merancang program pelatihan kepemimpinan, sertifikasi layanan, dan skema kerja sama bersama mitra industri maupun komunitas untuk memperkuat daya saing portofolio usaha.',
                    'Di bawah koordinasinya, budaya organisasi yang inklusif, transparan, dan berorientasi pada keberlanjutan terus diperkuat sebagai fondasi utama pertumbuhan perusahaan.',
                ]),
                'bio_en' => implode("\n\n", [
                    'Dr. Nadia Rahmawati leads strategic partnership expansion, corporate governance compliance, public communications, and human capital development across RAKAMA.',
                    'She actively designs leadership development programs, service certifications, and collaborative frameworks with industry and community partners to elevate portfolio competitiveness.',
                    'Under her stewardship, an inclusive, transparent, and sustainability-minded organizational culture continues to anchor the long-term growth of the agency.',
                ]),
                'photo_path' => '/images/profile/exec-4.svg',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($executives as $executive) {
            Executive::query()->updateOrCreate(
                ['name' => $executive['name']],
                $executive
            );
        }

        $milestones = [
            [
                'period' => '2014',
                'title_id' => 'Pendirian & Konsolidasi Awal',
                'title_en' => 'Founding & Initial Consolidation',
                'description_id' => 'Pembentukan struktur dasar pengelola usaha untuk menginventarisasi aset produktif serta menyatukan koordinasi unit layanan awal.',
                'description_en' => 'Established the foundational enterprise management body to inventory productive assets and unify early service units.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'period' => '2017',
                'title_id' => 'Standardisasi Tata Kelola',
                'title_en' => 'Governance Standardization',
                'description_id' => 'Penyusunan pedoman SOP lintas unit, mekanisme audit mutu internal, dan pelaporan kinerja keuangan tahunan yang terukur.',
                'description_en' => 'Rolled out cross-unit SOP guidelines, internal quality audits, and measurable annual financial performance reporting.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'period' => '2020',
                'title_id' => 'Ketahanan & Diversifikasi Layanan',
                'title_en' => 'Resilience & Service Diversification',
                'description_id' => 'Perluasan layanan digital dan penyesuaian portofolio ke sektor kesehatan, akomodasi, serta edukasi terapan untuk menjaga ketahanan operasional.',
                'description_en' => 'Expanded digital services and diversified into healthcare, hospitality, and applied education to protect operational resilience.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'period' => '2022',
                'title_id' => 'Penguatan Kemitraan Strategis',
                'title_en' => 'Strategic Partnership Expansion',
                'description_id' => 'Pembukaan skema kolaborasi industri dan penguatan tata kelola unit usaha berbadan hukum guna memperluas jangkauan pasar.',
                'description_en' => 'Launched industry collaboration frameworks and strengthened legal-entity unit governance to widen market reach.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'period' => '2024-2025',
                'title_id' => 'Integrasi Platform Digital',
                'title_en' => 'Digital Platform Integration',
                'description_id' => 'Modernisasi portal informasi publik, penyatuan dashboard kinerja waktu nyata, serta penerapan prinsip aksesibilitas dan privasi data.',
                'description_en' => 'Modernized the public portal, unified real-time performance dashboards, and embedded accessibility and data privacy principles.',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'period' => '2026-2027',
                'title_id' => 'Akselerasi Ekonomi Berkelanjutan',
                'title_en' => 'Sustainable Growth Acceleration',
                'description_id' => 'Fokus pada efisiensi energi, pemberdayaan rantai pasok lokal, inovasi layanan bernilai tambah, dan peningkatan kontribusi institusi.',
                'description_en' => 'Focusing on energy efficiency, local supply-chain empowerment, value-added service innovation, and stronger institutional contributions.',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($milestones as $milestone) {
            ProfileMilestone::query()->updateOrCreate(
                ['period' => $milestone['period']],
                $milestone
            );
        }
    }
}
