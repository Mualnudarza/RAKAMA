<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Services\HtmlSanitizerService;
use Illuminate\Database\Seeder;

final class PostSeeder extends Seeder
{
    public function run(): void
    {
        $sanitizer = app(HtmlSanitizerService::class);
        $categories = Category::query()->ofType(Category::TYPE_POST)->pluck('id', 'slug');
        $authorId = User::query()->where('role', User::ROLE_ADMIN)->value('id')
            ?? User::query()->value('id');

        if ($authorId === null) {
            return;
        }

        $posts = [
            // Berita (4 published)
            [
                'slug' => 'rakama-perkuat-tata-kelola-unit-usaha-2026',
                'category' => 'berita',
                'days_ago' => 3,
                'image' => '/images/news/news-1.svg',
                'views' => 142,
                'status' => Post::STATUS_PUBLISHED,
                'title_id' => 'RAKAMA Perkuat Standar Tata Kelola Lintas Unit Usaha Tahun 2026',
                'title_en' => 'RAKAMA Strengthens Cross-Unit Governance Standards for 2026',
                'excerpt_id' => 'Penerapan sistem pelaporan terpadu dan peninjauan SOP tahunan menjadi langkah nyata peningkatan akuntabilitas.',
                'excerpt_en' => 'Unified reporting systems and annual SOP reviews mark a concrete step forward in institutional accountability.',
                'body_id' => '<p>Dalam rapat koordinasi awal tahun, RAKAMA menetapkan pembaruan standar tata kelola yang mencakup seluruh unit usaha berbadan hukum, non-badan hukum, dan unit kerja khusus.</p><h3>Fokus Pembaruan</h3><ul><li>Integrasi jadwal pelaporan keuangan dan kinerja bulanan.</li><li>Penguatan audit mutu internal berbasis indikator risiko.</li><li>Peningkatan transparansi informasi layanan bagi mitra dan masyarakat.</li></ul>',
                'body_en' => '<p>During its early-year coordination meeting, RAKAMA established updated governance standards covering legal entities, non-legal entities, and special work units.</p><h3>Key Update Areas</h3><ul><li>Unified monthly financial and operational reporting calendars.</li><li>Risk-based internal quality audit enhancements.</li><li>Improved public service transparency for partners and citizens.</li></ul>',
            ],
            [
                'slug' => 'inisiatif-efisiensi-energi-di-seluruh-fasilitas',
                'category' => 'berita',
                'days_ago' => 11,
                'image' => '/images/news/news-2.svg',
                'views' => 118,
                'status' => Post::STATUS_PUBLISHED,
                'title_id' => 'Program Efisiensi Energi Capai Penurunan Konsumsi Listrik 14 Persen',
                'title_en' => 'Energy Efficiency Program Cuts Electricity Usage by 14 Percent',
                'excerpt_id' => 'Kolaborasi Unit Lestari Energi bersama pengelola gedung menghasilkan penghematan operasional yang signifikan.',
                'excerpt_en' => 'Collaboration between the Lestari Energi Unit and building managers yielded meaningful operational savings.',
                'body_id' => '<p>Optimalisasi pencahayaan LED, jadwal pendingin ruangan berbasis okupansi, dan pemeliharaan panel listrik berkala berhasil menekan konsumsi energi sebesar 14 persen dalam dua triwulan terakhir.</p><p>Program ini akan diperluas ke seluruh area layanan kuliner dan penginapan sepanjang tahun berjalan.</p>',
                'body_en' => '<p>LED lighting upgrades, occupancy-based HVAC scheduling, and routine panel maintenance reduced energy consumption by 14 percent over the past two quarters.</p><p>The initiative will expand across culinary and hospitality properties later this year.</p>',
            ],
            [
                'slug' => 'peningkatan-layanan-digital-mitra-dan-pelanggan',
                'category' => 'berita',
                'days_ago' => 24,
                'image' => '/images/news/news-3.svg',
                'views' => 96,
                'status' => Post::STATUS_PUBLISHED,
                'title_id' => 'Transformasi Digital Permudah Akses Informasi dan Reservasi Unit',
                'title_en' => 'Digital Transformation Simplifies Information Access and Bookings',
                'excerpt_id' => 'Portal terbaru RAKAMA menghadirkan direktori dwibahasa, pencarian cepat, dan kanal komunikasi terpusat.',
                'excerpt_en' => 'The new RAKAMA portal delivers a bilingual directory, instant search, and centralized communication channels.',
                'body_id' => '<p>Melalui pembaruan portal resmi, masyarakat dan calon mitra kini dapat menelusuri informasi unit usaha dalam Bahasa Indonesia dan Inggris dengan navigasi yang ramah perangkat seluler serta aksesibel.</p>',
                'body_en' => '<p>With the refreshed official portal, citizens and prospective partners can browse business unit details in Indonesian and English through a mobile-friendly, accessible interface.</p>',
            ],
            [
                'slug' => 'forum-sinergi-kemitraan-usaha-daerah',
                'category' => 'berita',
                'days_ago' => 42,
                'image' => '/images/news/news-5.svg',
                'views' => 84,
                'status' => Post::STATUS_PUBLISHED,
                'title_id' => 'Forum Sinergi Kemitraan Hadirkan 25 Pelaku Usaha Lokal',
                'title_en' => 'Partnership Synergy Forum Gathers 25 Local Enterprises',
                'excerpt_id' => 'Ajang temu mitra membuka peluang integrasi rantai pasok pangan, logistik, dan jasa kreatif.',
                'excerpt_en' => 'The partner forum unlocked opportunities to integrate local food, logistics, and creative service supply chains.',
                'body_id' => '<p>Sebanyak 25 pelaku usaha lokal mengikuti sesi diskusi dan kurasi produk untuk memperkuat pasokan di lingkungan Citra Kuliner Hub dan Sentra Niaga Retail.</p>',
                'body_en' => '<p>Twenty-five local enterprises joined panel discussions and product curation sessions to strengthen supply pipelines for Citra Kuliner Hub and Sentra Niaga Retail.</p>',
            ],

            // Artikel (4 published)
            [
                'slug' => 'pentingnya-transparansi-dalam-pengelolaan-aset',
                'category' => 'artikel',
                'days_ago' => 7,
                'image' => '/images/news/news-4.svg',
                'views' => 134,
                'status' => Post::STATUS_PUBLISHED,
                'title_id' => 'Mengapa Transparansi Menjadi Fondasi Pengelolaan Aset Institusi',
                'title_en' => 'Why Transparency Forms the Foundation of Institutional Asset Stewardship',
                'excerpt_id' => 'Keterbukaan data kinerja memperkuat kepercayaan pemangku kepentingan dan kualitas keputusan bisnis.',
                'excerpt_en' => 'Open performance data reinforces stakeholder trust and improves business decision quality.',
                'body_id' => '<p>Pengelolaan aset yang baik tidak semata diukur dari besaran pendapatan, melainkan dari kejelasan prosedur, akurasi pencatatan, dan kemudahan audit.</p><blockquote>Transparansi bukan beban administrasi, melainkan investasi kepercayaan jangka panjang.</blockquote><p>Dengan dukungan SOP baku dan dasbor pemantauan terukur, setiap pengelola unit dapat mengambil keputusan berbasis bukti secara lebih cepat.</p>',
                'body_en' => '<p>Sound asset stewardship is measured not solely by revenue scale, but by clear procedures, accurate records, and audit readiness.</p><blockquote>Transparency is not an administrative burden; it is a long-term investment in trust.</blockquote><p>Supported by standardized SOPs and measurable monitoring dashboards, unit leaders can make evidence-based decisions faster.</p>',
            ],
            [
                'slug' => 'strategi-layanan-prima-di-sektor-hospitality',
                'category' => 'artikel',
                'days_ago' => 19,
                'image' => '/images/news/news-6.svg',
                'views' => 77,
                'status' => Post::STATUS_PUBLISHED,
                'title_id' => 'Lima Prinsip Layanan Prima pada Unit Perhotelan dan Konvensi',
                'title_en' => 'Five Service Excellence Principles in Hospitality and Convention Units',
                'excerpt_id' => 'Konsistensi keramahan, kebersihan fasilitas, dan kecepatan respons menentukan kepuasan tamu.',
                'excerpt_en' => 'Consistent hospitality, spotless facilities, and rapid response define guest satisfaction.',
                'body_id' => '<p>Tamu modern menilai mutu penginapan dan ruang pertemuan dari detail kecil sejak pemesanan hingga kepulangan. Standarisasi lima titik layanan utama membantu menjaga pengalaman positif di setiap kunjungan.</p>',
                'body_en' => '<p>Modern guests evaluate lodging and convention venues by every small touchpoint from booking to departure. Standardizing five core service checkpoints keeps experiences consistently positive.</p>',
            ],
            [
                'slug' => 'menjaga-keseimbangan-profit-dan-keberlanjutan',
                'category' => 'artikel',
                'days_ago' => 54,
                'image' => '/images/news/news-2.svg',
                'views' => 91,
                'status' => Post::STATUS_PUBLISHED,
                'title_id' => 'Menjaga Keseimbangan Kinerja Ekonomi dan Keberlanjutan Lingkungan',
                'title_en' => 'Balancing Economic Performance and Environmental Sustainability',
                'excerpt_id' => 'Efisiensi operasional hijau terbukti mampu meningkatkan margin sekaligus menurunkan dampak lingkungan.',
                'excerpt_en' => 'Green operational efficiency has proven capable of lifting margins while reducing environmental footprint.',
                'body_id' => '<p>Praktik ramah lingkungan seperti pengurangan plastik sekali pakai dan pengelolaan energi terukur kini menjadi standar harapan pelanggan sekaligus penghemat biaya jangka panjang.</p>',
                'body_en' => '<p>Eco-conscious practices such as cutting single-use plastics and tracking energy consumption have become both customer expectations and long-term cost savers.</p>',
            ],
            [
                'slug' => 'praktik-baik-keamanan-data-layanan-publik',
                'category' => 'artikel',
                'days_ago' => 76,
                'image' => '/images/news/news-3.svg',
                'views' => 68,
                'status' => Post::STATUS_PUBLISHED,
                'title_id' => 'Praktik Baik Minimalisasi Data pada Portal Layanan Publik',
                'title_en' => 'Best Practices for Data Minimization on Public Service Portals',
                'excerpt_id' => 'Mengumpulkan hanya data yang benar-benar diperlukan mengurangi risiko kebocoran dan meningkatkan privasi.',
                'excerpt_en' => 'Collecting only strictly necessary data lowers breach risk and strengthens visitor privacy.',
                'body_id' => '<p>Prinsip privasi sejak perancangan (privacy by design) dapat dimulai dari hal sederhana seperti tidak menyimpan alamat IP mentah pada analitik kunjungan dan memvalidasi setiap berkas unggahan secara ketat.</p>',
                'body_en' => '<p>Privacy by design starts with practical measures such as avoiding raw IP storage in analytics and strictly validating every uploaded file.</p>',
            ],

            // Pengumuman (4 published)
            [
                'slug' => 'jadwal-operasional-layanan-triwulan-ii',
                'category' => 'pengumuman',
                'days_ago' => 5,
                'image' => '/images/news/news-6.svg',
                'views' => 112,
                'status' => Post::STATUS_PUBLISHED,
                'title_id' => 'Pemberitahuan Jadwal Layanan Terpadu Triwulan Berjalan',
                'title_en' => 'Integrated Service Desk Schedule Notice for the Current Quarter',
                'excerpt_id' => 'Layanan administrasi dan kemitraan beroperasi setiap Senin hingga Jumat pukul 08.00 - 16.00 WIB.',
                'excerpt_en' => 'Administrative and partnership services operate Monday through Friday from 08:00 to 16:00 WIB.',
                'body_id' => '<p>Diinformasikan kepada seluruh mitra dan pengunjung bahwa layanan meja informasi RAKAMA tetap beroperasi normal setiap Senin hingga Jumat pukul 08.00 - 16.00 WIB. Pesan di luar jam kerja dapat dikirim melalui formulir Hubungi Kami.</p>',
                'body_en' => '<p>All partners and visitors are informed that the RAKAMA service desk operates normally Monday through Friday from 08:00 to 16:00 WIB. Inquiries outside office hours can be submitted via our Contact Us form.</p>',
            ],
            [
                'slug' => 'undangan-penjajakan-mitra-pengadaan-2026',
                'category' => 'pengumuman',
                'days_ago' => 16,
                'image' => '/images/news/news-5.svg',
                'views' => 89,
                'status' => Post::STATUS_PUBLISHED,
                'title_id' => 'Pembukaan Penjajakan Calon Mitra Penyedia Bahan Ramah Lingkungan',
                'title_en' => 'Call for Prospective Eco-Friendly Supply Partners',
                'excerpt_id' => 'Calon pemasok produk kemasan biodegradable dan kebutuhan operasional diundang mengirimkan profil usaha.',
                'excerpt_en' => 'Prospective suppliers of biodegradable packaging and operational essentials are invited to submit company profiles.',
                'body_id' => '<p>Dalam rangka mendukung program operasional hijau, RAKAMA mengundang pelaku usaha yang memiliki kapasitas pasok produk ramah lingkungan untuk mengajukan perkenalan perusahaan melalui kanal resmi.</p>',
                'body_en' => '<p>To support green operations, RAKAMA invites capable suppliers of eco-friendly products to submit introductory company profiles through our official channels.</p>',
            ],
            [
                'slug' => 'pemeliharaan-terjadwal-layanan-informasi',
                'category' => 'pengumuman',
                'days_ago' => 38,
                'image' => '/images/news/news-1.svg',
                'views' => 63,
                'status' => Post::STATUS_PUBLISHED,
                'title_id' => 'Pemeliharaan Terjadwal Infrastruktur Portal Digital',
                'title_en' => 'Scheduled Maintenance for Digital Portal Infrastructure',
                'excerpt_id' => 'Pembaruan sistem dilakukan pada akhir pekan untuk menjaga keandalan dan keamanan akses.',
                'excerpt_en' => 'Routine system updates are scheduled on weekends to maintain reliability and security.',
                'body_id' => '<p>Tim Mitra Digital akan melaksanakan pemeliharaan berkala pada sistem cadangan dan pembaruan keamanan server pada malam akhir pekan. Mohon maaf atas ketidaknyamanan sementara bila terjadi jeda akses singkat.</p>',
                'body_en' => '<p>The Mitra Digital team will conduct scheduled backup and security maintenance during weekend evening hours. We apologize for any brief access interruption.</p>',
            ],
            [
                'slug' => 'publikasi-dokumen-profil-perusahaan-2026',
                'category' => 'pengumuman',
                'days_ago' => 83,
                'image' => '/images/news/news-4.svg',
                'views' => 105,
                'status' => Post::STATUS_PUBLISHED,
                'title_id' => 'Dokumen Profil Perusahaan RAKAMA Edisi 2026 Telah Tersedia',
                'title_en' => 'RAKAMA 2026 Company Profile Document Is Now Available',
                'excerpt_id' => 'Masyarakat dan mitra dapat mengunduh ringkasan profil institusi serta portofolio unit usaha dalam format PDF.',
                'excerpt_en' => 'Visitors and partners may download the institutional overview and business unit portfolio in PDF format.',
                'body_id' => '<p>Dokumen Company Profile RAKAMA edisi terbaru sudah dapat diunduh langsung melalui tautan Unduh Profil pada bagian atas maupun kaki halaman portal ini.</p>',
                'body_en' => '<p>The latest RAKAMA Company Profile PDF is now available for direct download via the Download Profile link in the portal header and footer.</p>',
            ],

            // Draft (1 unpublished)
            [
                'slug' => 'draf-laporan-kinerja-semester-mendatang',
                'category' => 'artikel',
                'days_ago' => 0,
                'image' => '/images/news/news-4.svg',
                'views' => 0,
                'status' => Post::STATUS_DRAFT,
                'title_id' => 'Draf Ringkasan Evaluasi Kinerja Semester Mendatang',
                'title_en' => 'Draft Upcoming Semester Performance Review Summary',
                'excerpt_id' => 'Artikel internal berstatus draf untuk verifikasi pratinjau CMS dan tidak tampil di situs publik.',
                'excerpt_en' => 'Internal draft article for CMS verification; hidden from public listings.',
                'body_id' => '<p>Naskah ini masih dalam tahap penyuntingan redaksi dan menunggu persetujuan publikasi dari administrator.</p>',
                'body_en' => '<p>This draft remains under editorial review and awaits publication approval from an administrator.</p>',
            ],
        ];

        foreach ($posts as $post) {
            $publishedAt = $post['status'] === Post::STATUS_PUBLISHED
                ? now()->subDays($post['days_ago'])->setHour(9)->setMinute(0)
                : null;

            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'category_id' => $categories->get($post['category']),
                    'author_id' => $authorId,
                    'title_id' => $post['title_id'],
                    'title_en' => $post['title_en'],
                    'excerpt_id' => $post['excerpt_id'],
                    'excerpt_en' => $post['excerpt_en'],
                    'body_id' => $sanitizer->clean($post['body_id']),
                    'body_en' => $sanitizer->clean($post['body_en']),
                    'featured_image' => $post['image'],
                    'status' => $post['status'],
                    'published_at' => $publishedAt,
                    'views_count' => $post['views'],
                    'meta_title_id' => $post['title_id'].' - RAKAMA',
                    'meta_title_en' => $post['title_en'].' - RAKAMA',
                    'meta_description_id' => $post['excerpt_id'],
                    'meta_description_en' => $post['excerpt_en'],
                ]
            );
        }
    }
}
