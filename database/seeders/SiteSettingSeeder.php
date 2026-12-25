<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Services\SiteSettingsService;
use Illuminate\Database\Seeder;

final class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Brand
            [
                'group' => 'brand',
                'key' => 'brand_name',
                'value_id' => 'RAKAMA',
                'value_en' => 'RAKAMA',
                'type' => 'text',
            ],
            [
                'group' => 'brand',
                'key' => 'brand_tagline',
                'value_id' => 'Badan Pengelola Usaha Terpadu',
                'value_en' => 'Integrated Enterprise Management Agency',
                'type' => 'text',
            ],
            [
                'group' => 'brand',
                'key' => 'brand_description',
                'value_id' => 'RAKAMA mengelola portofolio unit usaha strategis secara profesional, transparan, dan berkelanjutan guna memperkuat kemandirian institusi serta mutu layanan publik.',
                'value_en' => 'RAKAMA manages a portfolio of strategic business units with professionalism, transparency, and sustainability to strengthen institutional resilience and public service quality.',
                'type' => 'textarea',
            ],
            [
                'group' => 'brand',
                'key' => 'brand_logo',
                'value_id' => '/images/rakama-logo.svg',
                'value_en' => '/images/rakama-logo.svg',
                'type' => 'text',
            ],
            [
                'group' => 'brand',
                'key' => 'brand_logo_white',
                'value_id' => '/images/rakama-logo-white.svg',
                'value_en' => '/images/rakama-logo-white.svg',
                'type' => 'text',
            ],

            // Contact
            [
                'group' => 'contact',
                'key' => 'contact_location',
                'value_id' => 'Kota Malang, Jawa Timur',
                'value_en' => 'Malang City, East Java',
                'type' => 'text',
            ],
            [
                'group' => 'contact',
                'key' => 'contact_address',
                'value_id' => 'Gedung Layanan Terpadu Lt. 3, Jl. Nusantara Raya No. 10, Lowokwaru, Kota Malang, Jawa Timur 65141, Indonesia',
                'value_en' => 'Integrated Service Building, 3rd Floor, Jl. Nusantara Raya No. 10, Lowokwaru, Malang City, East Java 65141, Indonesia',
                'type' => 'textarea',
            ],
            [
                'group' => 'contact',
                'key' => 'contact_phone',
                'value_id' => '(+62) 800-0000-0000',
                'value_en' => '(+62) 800-0000-0000',
                'type' => 'text',
            ],
            [
                'group' => 'contact',
                'key' => 'contact_whatsapp',
                'value_id' => '6280000000000',
                'value_en' => '6280000000000',
                'type' => 'text',
            ],
            [
                'group' => 'contact',
                'key' => 'contact_email',
                'value_id' => 'info@rakama.local',
                'value_en' => 'info@rakama.local',
                'type' => 'email',
            ],
            [
                'group' => 'contact',
                'key' => 'contact_security_email',
                'value_id' => 'security@rakama.local',
                'value_en' => 'security@rakama.local',
                'type' => 'email',
            ],
            [
                'group' => 'contact',
                'key' => 'contact_hours',
                'value_id' => 'Senin - Jumat, 08:00 - 16:00 WIB',
                'value_en' => 'Monday - Friday, 08:00 - 16:00 WIB',
                'type' => 'text',
            ],

            // Social
            [
                'group' => 'social',
                'key' => 'social_instagram',
                'value_id' => 'https://instagram.com/rakama.official',
                'value_en' => 'https://instagram.com/rakama.official',
                'type' => 'url',
            ],
            [
                'group' => 'social',
                'key' => 'social_youtube',
                'value_id' => 'https://youtube.com/@rakamaofficial',
                'value_en' => 'https://youtube.com/@rakamaofficial',
                'type' => 'url',
            ],
            [
                'group' => 'social',
                'key' => 'social_linkedin',
                'value_id' => 'https://linkedin.com/company/rakama-official',
                'value_en' => 'https://linkedin.com/company/rakama-official',
                'type' => 'url',
            ],

            // Map
            [
                'group' => 'map',
                'key' => 'map_embed_url',
                'value_id' => '',
                'value_en' => '',
                'type' => 'embed',
            ],
            [
                'group' => 'map',
                'key' => 'map_coordinates',
                'value_id' => '-7.9526, 112.6139',
                'value_en' => '-7.9526, 112.6139',
                'type' => 'text',
            ],

            // Documents & surveys
            [
                'group' => 'documents',
                'key' => 'compro_pdf_url',
                'value_id' => '/storage/documents/rakama-company-profile.pdf',
                'value_en' => '/storage/documents/rakama-company-profile.pdf',
                'type' => 'file',
            ],
            [
                'group' => 'documents',
                'key' => 'survey_url',
                'value_id' => '/hubungi-kami',
                'value_en' => '/hubungi-kami',
                'type' => 'url',
            ],

            // Footer
            [
                'group' => 'footer',
                'key' => 'footer_copyright',
                'value_id' => '2026 RAKAMA - Badan Pengelola Usaha Terpadu. Seluruh hak cipta dilindungi.',
                'value_en' => '2026 RAKAMA - Integrated Enterprise Management Agency. All rights reserved.',
                'type' => 'text',
            ],
            [
                'group' => 'footer',
                'key' => 'footer_disclaimer',
                'value_id' => 'Data dan publikasi pada portal ini bersifat demonstratif netral (white-label) dan dapat dikelola penuh melalui panel CMS admin.',
                'value_en' => 'Data and publications on this portal are neutral white-label samples and can be managed directly through the admin CMS panel.',
                'type' => 'textarea',
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        app(SiteSettingsService::class)->flush();
    }
}
