<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Page;
use App\Services\HtmlSanitizerService;
use Illuminate\Database\Seeder;

final class PageSeeder extends Seeder
{
    public function run(): void
    {
        $sanitizer = app(HtmlSanitizerService::class);

        $pages = [
            [
                'slug' => 'profil',
                'template' => 'profile',
                'title_id' => 'Profil RAKAMA',
                'title_en' => 'About RAKAMA',
                'subtitle_id' => 'Mengenal struktur, mandat, visi, misi, dan nilai dasar Badan Pengelola Usaha Terpadu.',
                'subtitle_en' => 'Understanding the structure, mandate, vision, mission, and core values of the Integrated Enterprise Management Agency.',
                'excerpt_id' => 'RAKAMA adalah unit pengelola portofolio usaha yang berfokus pada tata kelola bersih, kemandirian pendanaan, dan pelayanan prima.',
                'excerpt_en' => 'RAKAMA is an enterprise portfolio management body focused on clean governance, financial resilience, and service excellence.',
                'body_id' => <<<'HTML'
<h2>Tentang RAKAMA</h2>
<p>RAKAMA dibentuk sebagai wadah koordinasi dan pengembangan usaha strategis yang mengedepankan prinsip profesionalisme, transparansi, dan akuntabilitas. Seluruh unit di bawah pengelolaan kami beroperasi dengan standar mutu terukur untuk mendukung kemandirian institusi serta memperluas manfaat bagi masyarakat.</p>
<h2 id="visi-misi">Visi dan Misi</h2>
<p><strong>Visi:</strong> Menjadi badan pengelola usaha yang unggul, berdaya saing, dan berkelanjutan dalam menciptakan nilai tambah ekonomi serta layanan publik berkualitas.</p>
<ul>
<li>Mengembangkan portofolio unit usaha berbasis inovasi dan kebutuhan pemangku kepentingan.</li>
<li>Menerapkan tata kelola perusahaan yang bersih, transparan, dan patuh regulasi.</li>
<li>Meningkatkan kualitas sumber daya manusia yang kompeten dan berintegritas.</li>
<li>Membangun kemitraan strategis jangka panjang dengan dunia usaha dan komunitas.</li>
</ul>
<h2 id="tugas-pokok-dan-fungsi">Tugas Pokok dan Fungsi</h2>
<p>RAKAMA melaksanakan perencanaan bisnis, pengawasan kinerja keuangan, pembinaan operasional unit usaha, serta fasilitasi kemitraan komersial sesuai ketentuan yang berlaku.</p>
<ol>
<li>Menyusun peta jalan dan rencana strategis pengembangan unit usaha.</li>
<li>Melakukan evaluasi kinerja, audit mutu internal, dan pelaporan keuangan berkala.</li>
<li>Mengoptimalkan pemanfaatan aset serta sarana prasarana produktif.</li>
<li>Menyelenggarakan layanan konsultasi dan koordinasi lintas unit.</li>
</ol>
<h2 id="peran-dan-nilai-dasar">Peran dan Nilai Dasar</h2>
<p>Sebagai penggerak ekonomi institusional, RAKAMA menjembatani potensi aset dan keahlian profesional menjadi layanan nyata yang memberi dampak ekonomi maupun sosial secara seimbang.</p>
<h2 id="nilai-organisasi">Nilai Organisasi</h2>
<table>
<thead>
<tr><th>Nilai</th><th>Makna Operasional</th></tr>
</thead>
<tbody>
<tr><td>Integritas</td><td>Menjaga kejujuran, etika bisnis, dan kepatuhan penuh terhadap aturan.</td></tr>
<tr><td>Profesionalisme</td><td>Bekerja berbasis data, kompetensi, dan orientasi mutu layanan.</td></tr>
<tr><td>Transparansi</td><td>Menyajikan informasi kinerja dan tata kelola secara terbuka dan akuntabel.</td></tr>
<tr><td>Keberlanjutan</td><td>Menyeimbangkan pertumbuhan usaha dengan tanggung jawab sosial dan lingkungan.</td></tr>
</tbody>
</table>
HTML,
                'body_en' => <<<'HTML'
<h2>About RAKAMA</h2>
<p>RAKAMA serves as the coordination and strategic enterprise development hub grounded in professionalism, transparency, and accountability. Every managed unit operates under measurable quality standards to support institutional resilience and deliver lasting public benefits.</p>
<h2 id="visi-misi">Vision and Mission</h2>
<p><strong>Vision:</strong> To become a resilient, competitive, and sustainable enterprise management agency generating economic value and high-quality public services.</p>
<ul>
<li>Develop an innovative business unit portfolio responsive to stakeholder needs.</li>
<li>Implement clean, transparent, and regulation-compliant corporate governance.</li>
<li>Strengthen competent and high-integrity human capital across all units.</li>
<li>Foster long-term strategic partnerships with industry and community actors.</li>
</ul>
<h2 id="tugas-pokok-dan-fungsi">Core Duties and Functions</h2>
<p>RAKAMA conducts business planning, financial performance oversight, operational coaching for business units, and commercial partnership facilitation.</p>
<ol>
<li>Formulate strategic roadmaps and development plans for all business units.</li>
<li>Execute performance evaluations, internal quality audits, and periodic financial reporting.</li>
<li>Optimize the utilization of productive assets and shared facilities.</li>
<li>Provide advisory services and cross-unit operational coordination.</li>
</ol>
<h2 id="peran-dan-nilai-dasar">Roles and Core Values</h2>
<p>As an institutional economic catalyst, RAKAMA connects assets and professional expertise into tangible services balancing economic and social impact.</p>
<h2 id="nilai-organisasi">Organizational Values</h2>
<table>
<thead>
<tr><th>Value</th><th>Operational Meaning</th></tr>
</thead>
<tbody>
<tr><td>Integrity</td><td>Uphold honesty, business ethics, and full regulatory compliance.</td></tr>
<tr><td>Professionalism</td><td>Operate on data, competence, and a strong service-quality mindset.</td></tr>
<tr><td>Transparency</td><td>Present performance and governance information openly and accountably.</td></tr>
<tr><td>Sustainability</td><td>Balance enterprise growth with social and environmental responsibility.</td></tr>
</tbody>
</table>
HTML,
                'hero_image' => '/images/seed/hero-2.svg',
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'sumber-daya-manusia',
                'template' => 'profile',
                'title_id' => 'Sumber Daya Manusia',
                'title_en' => 'Human Resources',
                'subtitle_id' => 'Struktur talenta dan pengembangan kompetensi pengelola unit usaha.',
                'subtitle_en' => 'Talent structure and competency development for enterprise managers.',
                'excerpt_id' => 'Pengembangan kapasitas SDM menjadi fondasi utama kualitas layanan dan kinerja berkelanjutan RAKAMA.',
                'excerpt_en' => 'Human capital development is the core foundation of RAKAMA service quality and sustainable performance.',
                'body_id' => <<<'HTML'
<h2>Komitmen Pengembangan Talenta</h2>
<p>RAKAMA menempatkan sumber daya manusia sebagai aset paling strategis. Melalui program pelatihan berkelanjutan, sertifikasi profesi, dan sistem evaluasi kinerja yang adil, kami membangun tim yang adaptif terhadap dinamika pasar.</p>
<h3>Struktur Pengelolaan Utama</h3>
<ul>
<li>Direksi Pengelola Usaha dan Perencanaan Strategis</li>
<li>Divisi Keuangan, Audit Internal, dan Manajemen Risiko</li>
<li>Divisi Operasional dan Pembinaan Unit Usaha</li>
<li>Divisi Kemitraan, Pemasaran, dan Layanan Pelanggan</li>
<li>Divisi Tata Kelola Digital dan Sistem Informasi</li>
</ul>
<h3>Program Peningkatan Kapasitas</h3>
<p>Setiap tahun dilaksanakan lokakarya kepemimpinan, pelatihan pelayanan prima, literasi keuangan, serta kesadaran keamanan informasi bagi seluruh personel operasional.</p>
HTML,
                'body_en' => <<<'HTML'
<h2>Commitment to Talent Development</h2>
<p>RAKAMA regards human resources as its most strategic asset. Through continuous training, professional certification, and fair performance evaluation, we build teams able to adapt to dynamic market expectations.</p>
<h3>Core Management Structure</h3>
<ul>
<li>Enterprise Management and Strategic Planning Leadership</li>
<li>Finance, Internal Audit, and Risk Management Division</li>
<li>Operations and Business Unit Coaching Division</li>
<li>Partnerships, Marketing, and Customer Service Division</li>
<li>Digital Governance and Information Systems Division</li>
</ul>
<h3>Capacity Building Programs</h3>
<p>Annual programs cover leadership workshops, service excellence training, financial literacy, and information security awareness for all operational personnel.</p>
HTML,
                'hero_image' => '/images/seed/hero-1.svg',
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'rencana-strategis',
                'template' => 'governance',
                'title_id' => 'Rencana Strategis',
                'title_en' => 'Strategic Plan',
                'subtitle_id' => 'Peta jalan pengembangan usaha jangka menengah dan sasaran kinerja utama.',
                'subtitle_en' => 'Medium-term enterprise development roadmap and key performance targets.',
                'excerpt_id' => 'Rencana Strategis RAKAMA merumuskan arah pertumbuhan 5 tahun berbasis efisiensi, digitalisasi, dan keberlanjutan.',
                'excerpt_en' => 'The RAKAMA Strategic Plan outlines a 5-year growth trajectory grounded in efficiency, digitalization, and sustainability.',
                'body_id' => <<<'HTML'
<h2>Arah Strategis Lima Tahun</h2>
<p>Rencana Strategis RAKAMA disusun untuk memastikan pertumbuhan seluruh lini usaha berlangsung terarah, terukur, dan selaras dengan prioritas pengembangan institusi induk.</p>
<h3>Empat Pilar Utama</h3>
<ol>
<li><strong>Penguatan Tata Kelola:</strong> Standardisasi SOP lintas unit, digitalisasi pelaporan, dan mitigasi risiko terintegrasi.</li>
<li><strong>Diversifikasi Pendapatan:</strong> Pengembangan layanan bernilai tambah di sektor perhotelan, kesehatan, pendidikan, dan ritel.</li>
<li><strong>Transformasi Digital:</strong> Integrasi kanal layanan pelanggan, dashboard kinerja waktu nyata, dan keamanan data.</li>
<li><strong>Keberlanjutan &amp; Dampak Sosial:</strong> Efisiensi energi, pengelolaan limbah bertanggung jawab, dan pemberdayaan mitra lokal.</li>
</ol>
<h3>Tahapan Implementasi</h3>
<p>Evaluasi capaian dilakukan setiap triwulan melalui rapat tinjauan manajemen guna memastikan penyesuaian taktis tepat waktu terhadap indikator kinerja utama.</p>
HTML,
                'body_en' => <<<'HTML'
<h2>Five-Year Strategic Direction</h2>
<p>The RAKAMA Strategic Plan ensures disciplined, measurable expansion across all business lines aligned with institutional priorities.</p>
<h3>Four Strategic Pillars</h3>
<ol>
<li><strong>Governance Strengthening:</strong> Standardized cross-unit SOPs, digital reporting, and integrated risk mitigation.</li>
<li><strong>Revenue Diversification:</strong> Value-added services across hospitality, healthcare, education, and retail.</li>
<li><strong>Digital Transformation:</strong> Unified customer service channels, real-time performance dashboards, and data security.</li>
<li><strong>Sustainability &amp; Social Impact:</strong> Energy efficiency, responsible waste management, and local partner empowerment.</li>
</ol>
<h3>Implementation Cadence</h3>
<p>Progress is reviewed quarterly during management review sessions to ensure timely tactical alignment with key performance indicators.</p>
HTML,
                'hero_image' => '/images/seed/hero-2.svg',
                'is_published' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'standar-operasional-prosedur',
                'template' => 'governance',
                'title_id' => 'Standar Operasional Prosedur',
                'title_en' => 'Standard Operating Procedures',
                'subtitle_id' => 'Pedoman baku pelaksanaan operasional, pengadaan, layanan pelanggan, dan pelaporan.',
                'subtitle_en' => 'Standardized guidelines for operations, procurement, customer service, and reporting.',
                'excerpt_id' => 'Seluruh proses kerja strategis di lingkungan RAKAMA didukung SOP terdokumentasi yang ditinjau berkala.',
                'excerpt_en' => 'All strategic workflows at RAKAMA are supported by documented SOPs reviewed on a recurring schedule.',
                'body_id' => <<<'HTML'
<h2>Kerangka SOP Terpadu</h2>
<p>Dokumen Standar Operasional Prosedur (SOP) menjadi acuan utama agar setiap aktivitas operasional berlangsung konsisten, cepat, dan mudah diaudit.</p>
<table>
<thead>
<tr><th>Kode</th><th>Judul Prosedur</th><th>Cakupan</th></tr>
</thead>
<tbody>
<tr><td>SOP-01</td><td>Pengajuan Kemitraan Usaha</td><td>Seluruh calon mitra dan unit usaha</td></tr>
<tr><td>SOP-02</td><td>Pelaporan Keuangan Bulanan</td><td>Bendahara dan manajer unit</td></tr>
<tr><td>SOP-03</td><td>Penanganan Keluhan Layanan</td><td>Tim layanan pelanggan terpadu</td></tr>
<tr><td>SOP-04</td><td>Pengelolaan Aset dan Pemeliharaan</td><td>Divisi sarana dan prasarana</td></tr>
</tbody>
</table>
<p>Pembaruan dokumen dilakukan minimal satu kali dalam setahun mengikuti hasil evaluasi mutu internal dan masukan pemangku kepentingan.</p>
HTML,
                'body_en' => <<<'HTML'
<h2>Integrated SOP Framework</h2>
<p>Standard Operating Procedures (SOPs) serve as the primary reference ensuring consistent, timely, and auditable operations across every unit.</p>
<table>
<thead>
<tr><th>Code</th><th>Procedure Title</th><th>Scope</th></tr>
</thead>
<tbody>
<tr><td>SOP-01</td><td>Business Partnership Submission</td><td>All prospective partners and units</td></tr>
<tr><td>SOP-02</td><td>Monthly Financial Reporting</td><td>Treasurers and unit managers</td></tr>
<tr><td>SOP-03</td><td>Service Complaint Handling</td><td>Integrated customer service team</td></tr>
<tr><td>SOP-04</td><td>Asset Management and Maintenance</td><td>Facilities and infrastructure division</td></tr>
</tbody>
</table>
<p>Documents are reviewed at least annually based on internal quality audits and stakeholder feedback.</p>
HTML,
                'hero_image' => '/images/seed/hero-2.svg',
                'is_published' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'sumber-daya-sarana-prasarana',
                'template' => 'standard',
                'title_id' => 'Sumber Daya Sarana & Prasarana',
                'title_en' => 'Facilities & Infrastructure',
                'subtitle_id' => 'Optimalisasi aset fisik, gedung layanan, dan infrastruktur pendukung operasional.',
                'subtitle_en' => 'Optimization of physical assets, service buildings, and operational infrastructure.',
                'excerpt_id' => 'Daftar fasilitas strategis yang dikelola untuk mendukung kegiatan bisnis, konvensi, kesehatan, dan pendidikan.',
                'excerpt_en' => 'Overview of strategic facilities managed to support business, convention, healthcare, and education services.',
                'body_id' => <<<'HTML'
<h2>Pengelolaan Aset Produktif</h2>
<p>RAKAMA mengoptimalkan pemanfaatan gedung, ruang komersial, fasilitas penginapan, serta peralatan layanan secara terencana dengan mengutamakan keselamatan dan efisiensi energi.</p>
<ul>
<li><strong>Gedung Layanan Terpadu:</strong> Pusat administrasi, ruang rapat eksekutif, dan meja layanan mitra.</li>
<li><strong>Fasilitas Konvensi dan Aula:</strong> Kapasitas fleksibel untuk seminar, pameran, dan pertemuan berskala nasional.</li>
<li><strong>Akomodasi dan Guest House:</strong> Penginapan modern berstandar perhotelan untuk tamu institusi dan umum.</li>
<li><strong>Sarana Klinik dan Laboratorium:</strong> Ruang pelayanan kesehatan dan pengujian mutu berstandar higienis tinggi.</li>
</ul>
HTML,
                'body_en' => <<<'HTML'
<h2>Productive Asset Stewardship</h2>
<p>RAKAMA plans and optimizes the use of buildings, commercial spaces, accommodations, and service equipment with strong attention to safety and energy efficiency.</p>
<ul>
<li><strong>Integrated Service Building:</strong> Administrative hub, executive meeting rooms, and partner service desk.</li>
<li><strong>Convention and Hall Facilities:</strong> Flexible capacity for seminars, exhibitions, and national gatherings.</li>
<li><strong>Accommodations and Guest House:</strong> Modern hospitality-grade lodging for institutional and public guests.</li>
<li><strong>Clinic and Laboratory Spaces:</strong> Healthcare and quality testing facilities adhering to high hygiene standards.</li>
</ul>
HTML,
                'hero_image' => '/images/seed/hero-1.svg',
                'is_published' => true,
                'sort_order' => 5,
            ],
            [
                'slug' => 'accessibility',
                'template' => 'accessibility',
                'title_id' => 'Pernyataan Aksesibilitas',
                'title_en' => 'Accessibility Statement',
                'subtitle_id' => 'Komitmen menghadirkan portal digital yang inklusif bagi seluruh pengguna.',
                'subtitle_en' => 'Our commitment to providing an inclusive digital portal for all users.',
                'excerpt_id' => 'Portal RAKAMA dirancang mengacu pada pedoman aksesibilitas web WCAG 2.1 tingkat AA.',
                'excerpt_en' => 'The RAKAMA portal is designed with reference to WCAG 2.1 Level AA web accessibility guidelines.',
                'body_id' => <<<'HTML'
<h2>Komitmen Inklusivitas Digital</h2>
<p>RAKAMA berkomitmen memastikan portal web ini dapat diakses dengan nyaman oleh seluruh masyarakat, termasuk pengguna pembaca layar, navigasi papan ketik, serta pengguna dengan kebutuhan kontras dan ukuran teks khusus.</p>
<h3>Fitur Aksesibilitas Tersedia</h3>
<ul>
<li>Tautan cepat lewati ke konten utama (skip to main content).</li>
<li>Navigasi penuh menggunakan papan ketik dengan indikator fokus jelas.</li>
<li>Widget pengaturan ukuran teks, kontras tinggi, garis bawah tautan, dan pengurangan animasi.</li>
<li>Struktur heading semantik serta teks alternatif pada gambar konten.</li>
</ul>
<h3>Umpan Balik Aksesibilitas</h3>
<p>Apabila Anda menemukan kendala akses pada halaman tertentu, silakan sampaikan melalui halaman <a href="/hubungi-kami">Hubungi Kami</a> atau surel resmi <strong>info@rakama.local</strong>.</p>
HTML,
                'body_en' => <<<'HTML'
<h2>Digital Inclusivity Commitment</h2>
<p>RAKAMA is committed to ensuring this web portal remains accessible to everyone, including screen-reader users, keyboard-only navigators, and visitors requiring adjusted contrast or text sizing.</p>
<h3>Available Accessibility Features</h3>
<ul>
<li>Skip-to-main-content link available at the top of every page.</li>
<li>Full keyboard navigation with visible focus indicators.</li>
<li>Interactive widget for text size, high contrast, link underlines, and reduced motion.</li>
<li>Semantic heading structure and meaningful alternative text on content images.</li>
</ul>
<h3>Accessibility Feedback</h3>
<p>If you encounter any accessibility barrier on this portal, please reach out via our <a href="/hubungi-kami">Contact Us</a> page or email <strong>info@rakama.local</strong>.</p>
HTML,
                'hero_image' => '/images/seed/hero-2.svg',
                'is_published' => true,
                'sort_order' => 6,
            ],
            [
                'slug' => 'terms-of-use',
                'template' => 'legal',
                'title_id' => 'Ketentuan Penggunaan',
                'title_en' => 'Terms of Use',
                'subtitle_id' => 'Syarat dan ketentuan umum pemanfaatan informasi serta layanan pada portal RAKAMA.',
                'subtitle_en' => 'General terms and conditions governing the use of information and services on the RAKAMA portal.',
                'excerpt_id' => 'Ketentuan resmi mengenai penggunaan konten, tautan eksternal, dan batasan tanggung jawab portal.',
                'excerpt_en' => 'Official terms governing content usage, external links, and portal liability boundaries.',
                'body_id' => <<<'HTML'
<h2>Penerimaan Ketentuan</h2>
<p>Dengan mengakses portal ini, Anda menyetujui ketentuan penggunaan yang berlaku. Konten yang disajikan bertujuan memberikan informasi publik mengenai layanan, tata kelola, dan unit usaha RAKAMA.</p>
<h3>Hak Kekayaan Intelektual</h3>
<p>Seluruh materi teks, dokumentasi, dan rancangan visual pada portal ini dilindungi ketentuan hukum yang berlaku. Penggunaan ulang untuk keperluan informasi atau pendidikan diperbolehkan dengan mencantumkan sumber yang jelas.</p>
<h3>Tautan Eksternal</h3>
<p>Portal ini dapat memuat tautan menuju situs unit usaha atau mitra terkait. RAKAMA tidak bertanggung jawab atas isi maupun kebijakan privasi pada situs eksternal di luar pengelolaan langsung kami.</p>
<h3>Pembaruan Ketentuan</h3>
<p>Ketentuan penggunaan ini dapat diperbarui sewaktu-waktu tanpa pemberitahuan terlebih dahulu guna menyesuaikan kebutuhan operasional dan regulasi.</p>
HTML,
                'body_en' => <<<'HTML'
<h2>Acceptance of Terms</h2>
<p>By accessing this portal, you agree to these terms of use. Content is provided to deliver public information regarding RAKAMA services, governance, and business units.</p>
<h3>Intellectual Property</h3>
<p>All text materials, documents, and visual designs on this portal are protected under applicable law. Non-commercial reference and educational citation are permitted with proper attribution.</p>
<h3>External Links</h3>
<p>This portal may contain links to business unit or partner websites. RAKAMA is not responsible for the content or privacy practices of external sites outside our direct control.</p>
<h3>Updates to Terms</h3>
<p>These terms may be revised periodically without prior notice to reflect operational needs and regulatory updates.</p>
HTML,
                'hero_image' => null,
                'is_published' => true,
                'sort_order' => 7,
            ],
            [
                'slug' => 'privacy-policy',
                'template' => 'legal',
                'title_id' => 'Kebijakan Privasi',
                'title_en' => 'Privacy Policy',
                'subtitle_id' => 'Perlindungan data pengunjung, prinsip minimalisasi informasi, dan keamanan analitik.',
                'subtitle_en' => 'Visitor data protection, data minimization principles, and privacy-first analytics.',
                'excerpt_id' => 'RAKAMA menghormati privasi pengunjung dan tidak menyimpan alamat IP mentah pada pencatatan analitik.',
                'excerpt_en' => 'RAKAMA respects visitor privacy and never stores raw IP addresses in analytics logs.',
                'body_id' => <<<'HTML'
<h2>Prinsip Perlindungan Privasi</h2>
<p>RAKAMA menerapkan prinsip minimalisasi data dalam seluruh interaksi digital. Informasi yang dikumpulkan dibatasi hanya pada kebutuhan layanan resmi dan peningkatan mutu informasi publik.</p>
<h3>Data Formulir Kontak</h3>
<p>Ketika Anda mengirim pesan melalui formulir Hubungi Kami, nama, alamat surel, perihal, dan isi pesan hanya digunakan oleh tim pengelola untuk menindaklanjuti permintaan Anda.</p>
<h3>Analitik Ramah Privasi</h3>
<p>Pencatatan kunjungan halaman menggunakan hash kriptografi satu arah yang berputar setiap hari. Alamat IP mentah pengunjung tidak disimpan dalam basis data analitik dan tidak digunakan untuk pelacakan lintas situs.</p>
<h3>Kontak Terkait Privasi</h3>
<p>Pertanyaan mengenai pengelolaan data pribadi dapat disampaikan melalui <strong>security@rakama.local</strong>.</p>
HTML,
                'body_en' => <<<'HTML'
<h2>Privacy Protection Principles</h2>
<p>RAKAMA applies strict data minimization across all digital interactions. Information collected is limited strictly to fulfilling official service requests and improving public content quality.</p>
<h3>Contact Form Data</h3>
<p>When you submit a message through our Contact Us form, your name, email address, subject, and message are used solely by our team to respond to your inquiry.</p>
<h3>Privacy-First Analytics</h3>
<p>Page view metrics rely on a daily rotating one-way cryptographic hash. Raw visitor IP addresses are never stored in analytics tables and are never used for cross-site tracking.</p>
<h3>Privacy Contact</h3>
<p>Questions regarding personal data handling may be directed to <strong>security@rakama.local</strong>.</p>
HTML,
                'hero_image' => null,
                'is_published' => true,
                'sort_order' => 8,
            ],
            [
                'slug' => 'laporan-keuangan',
                'template' => 'governance',
                'title_id' => 'Laporan Keuangan',
                'title_en' => 'Financial Reports',
                'subtitle_id' => 'Ringkasan keterbukaan kinerja keuangan dan akuntabilitas pengelolaan usaha.',
                'subtitle_en' => 'Summary of financial performance disclosure and enterprise stewardship accountability.',
                'excerpt_id' => 'Komitmen pelaporan berkala untuk menjamin pengelolaan pendapatan dan biaya usaha secara transparan.',
                'excerpt_en' => 'Periodic reporting commitment ensuring transparent management of enterprise revenues and costs.',
                'body_id' => <<<'HTML'
<h2>Transparansi Kinerja Keuangan</h2>
<p>RAKAMA menerbitkan ringkasan kinerja keuangan tahunan yang telah melalui proses tinjauan internal dan audit independen sesuai standar akuntansi yang berlaku.</p>
<table>
<thead>
<tr><th>Periode</th><th>Status Tinjauan</th><th>Ringkasan Kinerja</th></tr>
</thead>
<tbody>
<tr><td>Tahun Buku 2025</td><td>Selesai Tinjauan</td><td>Pertumbuhan pendapatan konsolidasi positif dan efisiensi beban operasional terjaga.</td></tr>
<tr><td>Tahun Buku 2024</td><td>Diaudit</td><td>Kepatuhan pelaporan tepat waktu dan peningkatan kontribusi bersih institusi.</td></tr>
</tbody>
</table>
<p>Dokumen ringkasan versi publik dapat diminta melalui layanan informasi resmi di halaman Hubungi Kami.</p>
HTML,
                'body_en' => <<<'HTML'
<h2>Financial Performance Transparency</h2>
<p>RAKAMA publishes annual financial performance summaries reviewed internally and audited independently under applicable accounting standards.</p>
<table>
<thead>
<tr><th>Period</th><th>Review Status</th><th>Performance Summary</th></tr>
</thead>
<tbody>
<tr><td>Fiscal Year 2025</td><td>Review Complete</td><td>Positive consolidated revenue growth with disciplined operating expense control.</td></tr>
<tr><td>Fiscal Year 2024</td><td>Audited</td><td>On-time compliance reporting and increased net institutional contribution.</td></tr>
</tbody>
</table>
<p>Public summary copies may be requested through our official information desk on the Contact Us page.</p>
HTML,
                'hero_image' => '/images/seed/hero-2.svg',
                'is_published' => true,
                'sort_order' => 9,
            ],
            [
                'slug' => 'kontribusi-pnbp',
                'template' => 'governance',
                'title_id' => 'Kontribusi PNBP',
                'title_en' => 'Non-Tax Revenue Contribution',
                'subtitle_id' => 'Dukungan pendanaan mandiri bagi pengembangan fasilitas dan layanan institusi.',
                'subtitle_en' => 'Self-sustaining revenue support for institutional facilities and service development.',
                'excerpt_id' => 'Surplus operasional unit usaha disalurkan kembali untuk memperkuat kualitas layanan publik dan pengembangan inovasi.',
                'excerpt_en' => 'Operating surpluses from business units are reinvested to strengthen public service quality and innovation.',
                'body_id' => <<<'HTML'
<h2>Skema Kontribusi Berkelanjutan</h2>
<p>Salah satu mandat utama RAKAMA adalah menghasilkan kontribusi non-pajak yang sehat dan berkelanjutan guna mendukung operasional inti institusi tanpa membebani pengguna layanan.</p>
<ul>
<li>Optimalisasi margin operasional melalui efisiensi rantai pasok lintas unit.</li>
<li>Penyaluran kontribusi berkala sesuai target tahunan yang disepakati bersama.</li>
<li>Reinvestasi selektif pada peningkatan kualitas fasilitas dan transformasi layanan digital.</li>
</ul>
HTML,
                'body_en' => <<<'HTML'
<h2>Sustainable Contribution Model</h2>
<p>A core mandate of RAKAMA is generating healthy, sustainable non-tax revenue contributions that strengthen core institutional operations without overburdening service users.</p>
<ul>
<li>Optimizing operating margins through cross-unit supply chain efficiency.</li>
<li>Disbursing periodic contributions aligned with mutually agreed annual targets.</li>
<li>Selective reinvestment into facility upgrades and digital service transformation.</li>
</ul>
HTML,
                'hero_image' => '/images/seed/hero-3.svg',
                'is_published' => true,
                'sort_order' => 10,
            ],
            [
                'slug' => 'kolaborasi-sinergi',
                'template' => 'standard',
                'title_id' => 'Kolaborasi & Sinergi',
                'title_en' => 'Collaboration & Synergy',
                'subtitle_id' => 'Membangun ekosistem saling menguatkan antara unit usaha, komunitas, dan industri.',
                'subtitle_en' => 'Building a mutually reinforcing ecosystem across business units, communities, and industry.',
                'excerpt_id' => 'Program sinergi lintas sektor untuk mempercepat inovasi produk, layanan bersama, dan perluasan pasar.',
                'excerpt_en' => 'Cross-sector synergy programs accelerating product innovation, shared services, and market reach.',
                'body_id' => <<<'HTML'
<h2>Sinergi Lintas Ekosistem</h2>
<p>Pertumbuhan usaha modern menuntut keterhubungan yang erat antar-unit maupun dengan mitra eksternal. RAKAMA memfasilitasi berbagai program sinergi mulai dari pemanfaatan fasilitas bersama, pengadaan kolektif, hingga pengembangan produk kolaboratif.</p>
<h3>Fokus Kolaborasi Prioritas</h3>
<ul>
<li>Pengembangan layanan kesehatan dan edukasi berbasis riset terapan.</li>
<li>Integrasi rantai pasok bahan baku lokal bagi unit kuliner dan ritel.</li>
<li>Pemanfaatan teknologi digital bersama untuk meningkatkan pengalaman pelanggan.</li>
</ul>
HTML,
                'body_en' => <<<'HTML'
<h2>Cross-Ecosystem Synergy</h2>
<p>Modern enterprise growth relies on strong interconnection across internal units and external partners. RAKAMA facilitates shared-facility programs, joint procurement, and collaborative product development.</p>
<h3>Priority Collaboration Areas</h3>
<ul>
<li>Developing health and education services grounded in applied research.</li>
<li>Integrating local raw-material supply chains for culinary and retail units.</li>
<li>Sharing digital capabilities to elevate customer experience.</li>
</ul>
HTML,
                'hero_image' => '/images/seed/hero-3.svg',
                'is_published' => true,
                'sort_order' => 11,
            ],
            [
                'slug' => 'kemitraan',
                'template' => 'standard',
                'title_id' => 'Kemitraan Strategis',
                'title_en' => 'Strategic Partnership',
                'subtitle_id' => 'Peluang kerja sama bisnis, investasi layanan, dan pemanfaatan aset bersama.',
                'subtitle_en' => 'Opportunities for business cooperation, service investment, and shared asset utilization.',
                'excerpt_id' => 'Prosedur transparan bagi calon mitra industri, penyedia jasa, dan investor untuk bekerja sama dengan RAKAMA.',
                'excerpt_en' => 'Transparent procedures for industry partners, service providers, and investors seeking to collaborate with RAKAMA.',
                'body_id' => <<<'HTML'
<h2>Terbuka untuk Kemitraan Berkualitas</h2>
<p>RAKAMA membuka peluang kerja sama yang saling menguntungkan, adil, dan patuh hukum bersama badan usaha nasional maupun internasional.</p>
<h3>Alur Pengajuan Kemitraan</h3>
<ol>
<li>Pengajuan profil singkat dan proposal kerja sama melalui halaman Hubungi Kami.</li>
<li>Evaluasi kelayakan bisnis, teknis, dan kepatuhan regulasi oleh tim terkait.</li>
<li>Presentasi, negosiasi syarat kerja sama, dan penandatanganan nota kesepahaman.</li>
<li>Pelaksanaan operasional dengan pemantauan kinerja berkala.</li>
</ol>
HTML,
                'body_en' => <<<'HTML'
<h2>Open to Quality Partnerships</h2>
<p>RAKAMA welcomes fair, mutually beneficial, and legally compliant partnerships with national and international enterprises.</p>
<h3>Partnership Submission Workflow</h3>
<ol>
<li>Submit a brief profile and proposal through our Contact Us page.</li>
<li>Commercial, technical, and compliance feasibility review by the assigned team.</li>
<li>Presentation, negotiation of terms, and signing of the cooperation agreement.</li>
<li>Operational rollout with periodic performance monitoring.</li>
</ol>
HTML,
                'hero_image' => '/images/seed/hero-1.svg',
                'is_published' => true,
                'sort_order' => 12,
            ],
            [
                'slug' => 'unit-usaha-berbadan-hukum',
                'template' => 'standard',
                'title_id' => 'Unit Usaha Berbadan Hukum',
                'title_en' => 'Legal Entity Business Units',
                'subtitle_id' => 'Entitas perseroan dan unit komersial mandiri yang beroperasi secara profesional.',
                'subtitle_en' => 'Independent corporate entities and commercial ventures operating professionally.',
                'excerpt_id' => 'Ringkasan mandat dan tata kelola unit usaha berbadan hukum di bawah portofolio RAKAMA.',
                'excerpt_en' => 'Overview of the mandate and governance of legal-entity business units within the RAKAMA portfolio.',
                'body_id' => <<<'HTML'
<h2>Tata Kelola Entitas Berbadan Hukum</h2>
<p>Unit usaha berbadan hukum memiliki fleksibilitas operasional tinggi untuk menjalin kontrak komersial skala luas, mengelola investasi jangka panjang, serta mengembangkan merek layanan secara kompetitif dengan tetap tunduk pada pengawasan pemegang saham.</p>
HTML,
                'body_en' => <<<'HTML'
<h2>Governance of Legal Entities</h2>
<p>Legal-entity business units enjoy operational agility to enter large-scale commercial contracts, manage long-term investments, and grow competitive service brands under shareholder oversight.</p>
HTML,
                'hero_image' => '/images/seed/hero-1.svg',
                'is_published' => true,
                'sort_order' => 13,
            ],
            [
                'slug' => 'unit-usaha-non-badan-hukum',
                'template' => 'standard',
                'title_id' => 'Unit Usaha Non-Badan Hukum',
                'title_en' => 'Non-Legal Entity Business Units',
                'subtitle_id' => 'Unit layanan terpadu dan unit kerja khusus penopang ekosistem institusi.',
                'subtitle_en' => 'Integrated service units and special work units supporting the institutional ecosystem.',
                'excerpt_id' => 'Informasi pengelolaan unit usaha non-badan hukum serta unit kerja khusus layanan penunjang.',
                'excerpt_en' => 'Management information for non-legal entity business units and special supporting work units.',
                'body_id' => <<<'HTML'
<h2>Peran Unit Non-Badan Hukum dan Unit Khusus</h2>
<p>Unit usaha non-badan hukum serta unit kerja khusus berfokus menghadirkan layanan esensial yang dekat dengan kebutuhan harian civitas dan masyarakat, mulai dari fasilitas kuliner, klinik kesehatan, hingga pusat pelatihan keterampilan.</p>
HTML,
                'body_en' => <<<'HTML'
<h2>Role of Non-Legal Entities and Special Units</h2>
<p>Non-legal entity units and special work units focus on delivering essential everyday services, spanning culinary hubs, healthcare clinics, and professional training centers.</p>
HTML,
                'hero_image' => '/images/seed/hero-2.svg',
                'is_published' => true,
                'sort_order' => 14,
            ],
        ];

        foreach ($pages as $page) {
            $page['body_id'] = $sanitizer->clean($page['body_id']);
            $page['body_en'] = $sanitizer->clean($page['body_en']);
            $page['meta_title_id'] = $page['title_id'].' - RAKAMA';
            $page['meta_title_en'] = $page['title_en'].' - RAKAMA';
            $page['meta_description_id'] = $page['excerpt_id'];
            $page['meta_description_en'] = $page['excerpt_en'];

            Page::query()->updateOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }
}
