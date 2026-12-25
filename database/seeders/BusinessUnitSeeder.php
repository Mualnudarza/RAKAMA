<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BusinessUnit;
use App\Models\Category;
use App\Services\HtmlSanitizerService;
use Illuminate\Database\Seeder;

final class BusinessUnitSeeder extends Seeder
{
    public function run(): void
    {
        $sanitizer = app(HtmlSanitizerService::class);
        $categories = Category::query()
            ->ofType(Category::TYPE_BUSINESS_UNIT)
            ->pluck('id', 'slug');

        $units = [
            [
                'slug' => 'arka-stay-residence',
                'category_id' => $categories->get('perhotelan-dan-properti'),
                'entity_type' => BusinessUnit::TYPE_LEGAL_ENTITY,
                'name_id' => 'Arka Stay Residence',
                'name_en' => 'Arka Stay Residence',
                'summary_id' => 'Penginapan modern dan guest house berstandar perhotelan untuk tamu institusi, akademisi, dan wisatawan bisnis.',
                'summary_en' => 'Modern hospitality-grade residence and guest house serving institutional guests, academics, and business travelers.',
                'description_id' => '<p>Arka Stay Residence menyediakan 84 kamar nyaman dengan fasilitas ruang rapat, akses internet berkecepatan tinggi, serta layanan resepsionis 24 jam.</p><ul><li>Kamar Superior, Deluxe, dan Executive Suite</li><li>Paket menginap khusus kegiatan seminar dan lokakarya</li><li>Lokasi strategis di pusat kota Malang</li></ul>',
                'description_en' => '<p>Arka Stay Residence offers 84 comfortable rooms equipped with meeting spaces, high-speed internet, and 24-hour front desk service.</p><ul><li>Superior, Deluxe, and Executive Suite rooms</li><li>Dedicated group packages for seminars and workshops</li><li>Strategic location in central Malang</li></ul>',
                'logo_path' => '/images/partners/partner-1.svg',
                'cover_image' => '/images/units/unit-cover-1.svg',
                'external_url' => null,
                'email' => 'arkastay@rakama.local',
                'phone' => '(+62) 800-0001-0001',
                'address' => 'Jl. Cendana Raya No. 12, Kota Malang',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'puri-konvensi-hall',
                'category_id' => $categories->get('perhotelan-dan-properti'),
                'entity_type' => BusinessUnit::TYPE_LEGAL_ENTITY,
                'name_id' => 'Puri Konvensi Hall',
                'name_en' => 'Puri Konvensi Hall',
                'summary_id' => 'Gedung pertemuan dan aula serbaguna berkapasitas hingga 1.500 peserta untuk konferensi dan pameran.',
                'summary_en' => 'Multi-purpose convention center accommodating up to 1,500 guests for conferences and exhibitions.',
                'description_id' => '<p>Puri Konvensi Hall dilengkapi tata suara akustik modern, pencahayaan panggung profesional, area pameran luas, serta lahan parkir memadai.</p>',
                'description_en' => '<p>Puri Konvensi Hall features modern acoustic sound systems, professional stage lighting, expansive exhibition floors, and ample parking.</p>',
                'logo_path' => '/images/partners/partner-7.svg',
                'cover_image' => '/images/units/unit-cover-1.svg',
                'external_url' => null,
                'email' => 'konvensi@rakama.local',
                'phone' => '(+62) 800-0001-0002',
                'address' => 'Jl. Nusantara Raya No. 18, Kota Malang',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'nusantara-medical-center',
                'category_id' => $categories->get('kesehatan-dan-pendidikan'),
                'entity_type' => BusinessUnit::TYPE_LEGAL_ENTITY,
                'name_id' => 'Nusantara Medical Center',
                'name_en' => 'Nusantara Medical Center',
                'summary_id' => 'Klinik pratama dan layanan pemeriksaan kesehatan berkala dengan tenaga medis bersertifikasi.',
                'summary_en' => 'Primary clinic and periodic medical check-up center staffed by certified healthcare professionals.',
                'description_id' => '<p>Melayani konsultasi dokter umum, gigi, pemeriksaan laboratorium dasar, serta program pemeriksaan kesehatan korporasi secara terjadwal.</p>',
                'description_en' => '<p>Providing general practitioner consultations, dental care, basic laboratory diagnostics, and scheduled corporate medical check-up programs.</p>',
                'logo_path' => '/images/partners/partner-2.svg',
                'cover_image' => '/images/units/unit-cover-2.svg',
                'external_url' => null,
                'email' => 'klinik@rakama.local',
                'phone' => '(+62) 800-0002-0001',
                'address' => 'Jl. Melati Sehat No. 5, Kota Malang',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'bina-talenta-academy',
                'category_id' => $categories->get('kesehatan-dan-pendidikan'),
                'entity_type' => BusinessUnit::TYPE_NON_LEGAL_ENTITY,
                'name_id' => 'Bina Talenta Academy',
                'name_en' => 'Bina Talenta Academy',
                'summary_id' => 'Pusat pelatihan kompetensi, sertifikasi profesi, dan pengembangan kepemimpinan untuk instansi.',
                'summary_en' => 'Competency training, professional certification, and leadership development center for organizations.',
                'description_id' => '<p>Menyelenggarakan pelatihan tatap muka maupun daring di bidang manajemen proyek, layanan pelanggan, literasi data, dan tata kelola organisasi.</p>',
                'description_en' => '<p>Delivering in-person and online training in project management, customer service, data literacy, and organizational governance.</p>',
                'logo_path' => '/images/partners/partner-5.svg',
                'cover_image' => '/images/units/unit-cover-2.svg',
                'external_url' => null,
                'email' => 'academy@rakama.local',
                'phone' => '(+62) 800-0002-0002',
                'address' => 'Gedung Edukasi Lt. 2, Jl. Nusantara Raya No. 10, Kota Malang',
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'citra-kuliner-hub',
                'category_id' => $categories->get('kuliner-dan-retail'),
                'entity_type' => BusinessUnit::TYPE_NON_LEGAL_ENTITY,
                'name_id' => 'Citra Kuliner Hub',
                'name_en' => 'Citra Kuliner Hub',
                'summary_id' => 'Sentra kuliner higienis dan penyedia katering institusi dengan menu nusantara serta pilihan sehat.',
                'summary_en' => 'Hygienic culinary center and institutional catering provider offering Indonesian and balanced meal options.',
                'description_id' => '<p>Mengelola puluhan gerai makanan lokal terkurasi sekaligus dapur pusat katering untuk memenuhi kebutuhan rapat, seminar, dan acara resmi.</p>',
                'description_en' => '<p>Operating curated local food stalls alongside a central catering kitchen serving meetings, seminars, and official gatherings.</p>',
                'logo_path' => '/images/partners/partner-8.svg',
                'cover_image' => '/images/units/unit-cover-3.svg',
                'external_url' => null,
                'email' => 'kuliner@rakama.local',
                'phone' => '(+62) 800-0003-0001',
                'address' => 'Area Plaza Timur, Jl. Nusantara Raya No. 14, Kota Malang',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 5,
            ],
            [
                'slug' => 'sentra-niaga-retail',
                'category_id' => $categories->get('kuliner-dan-retail'),
                'entity_type' => BusinessUnit::TYPE_NON_LEGAL_ENTITY,
                'name_id' => 'Sentra Niaga Retail',
                'name_en' => 'Sentra Niaga Retail',
                'summary_id' => 'Gerai ritel kebutuhan harian, alat tulis kantor, dan cendera mata resmi berkualitas.',
                'summary_en' => 'Retail outlet offering everyday essentials, office stationery, and quality official merchandise.',
                'description_id' => '<p>Menghadirkan pengalaman belanja praktis dengan sistem pembayaran nontunai serta dukungan bagi produk UMKM binaan.</p>',
                'description_en' => '<p>Delivering convenient shopping with cashless payments while promoting curated products from local small enterprises.</p>',
                'logo_path' => '/images/partners/partner-4.svg',
                'cover_image' => '/images/units/unit-cover-3.svg',
                'external_url' => null,
                'email' => 'retail@rakama.local',
                'phone' => '(+62) 800-0003-0002',
                'address' => 'Gedung Layanan Terpadu Lt. 1, Jl. Nusantara Raya No. 10, Kota Malang',
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 6,
            ],
            [
                'slug' => 'unit-lestari-energi',
                'category_id' => $categories->get('perhotelan-dan-properti'),
                'entity_type' => BusinessUnit::TYPE_SPECIAL_UNIT,
                'name_id' => 'Unit Kerja Khusus Lestari Energi',
                'name_en' => 'Lestari Energi Special Unit',
                'summary_id' => 'Unit khusus pengelolaan efisiensi energi, panel surya atap, dan pemilahan limbah terpadu.',
                'summary_en' => 'Special unit overseeing energy efficiency, rooftop solar initiatives, and integrated waste sorting.',
                'description_id' => '<p>Bertanggung jawab memantau konsumsi listrik dan air di seluruh aset kelolaan serta merancang inisiatif pengurangan jejak karbon tahunan.</p>',
                'description_en' => '<p>Responsible for monitoring electricity and water consumption across managed assets and executing annual carbon-reduction initiatives.</p>',
                'logo_path' => '/images/partners/partner-6.svg',
                'cover_image' => '/images/units/unit-cover-4.svg',
                'external_url' => null,
                'email' => 'lestari@rakama.local',
                'phone' => '(+62) 800-0004-0001',
                'address' => 'Kompleks Operasional Utara, Kota Malang',
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 7,
            ],
            [
                'slug' => 'unit-mitra-digital',
                'category_id' => $categories->get('kesehatan-dan-pendidikan'),
                'entity_type' => BusinessUnit::TYPE_SPECIAL_UNIT,
                'name_id' => 'Unit Kerja Khusus Mitra Digital',
                'name_en' => 'Mitra Digital Special Unit',
                'summary_id' => 'Pusat layanan transformasi digital, pengelolaan sistem informasi, dan analitik operasional.',
                'summary_en' => 'Service hub for digital transformation, information system stewardship, and operational analytics.',
                'description_id' => '<p>Mendukung seluruh unit usaha RAKAMA dalam integrasi pembayaran digital, keamanan informasi, serta otomasi pelaporan kinerja.</p>',
                'description_en' => '<p>Supporting all RAKAMA business units in digital payment integration, information security, and automated performance reporting.</p>',
                'logo_path' => '/images/partners/partner-9.svg',
                'cover_image' => '/images/units/unit-cover-4.svg',
                'external_url' => null,
                'email' => 'digital@rakama.local',
                'phone' => '(+62) 800-0004-0002',
                'address' => 'Gedung Layanan Terpadu Lt. 3, Kota Malang',
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($units as $unit) {
            $unit['description_id'] = $sanitizer->clean($unit['description_id']);
            $unit['description_en'] = $sanitizer->clean($unit['description_en']);

            BusinessUnit::query()->updateOrCreate(
                ['slug' => $unit['slug']],
                $unit
            );
        }
    }
}
