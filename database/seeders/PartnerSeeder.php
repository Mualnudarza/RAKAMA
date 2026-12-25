<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

final class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            ['name' => 'Arka Stay Hospitality', 'logo_path' => '/images/partners/partner-1.svg', 'url' => null, 'sort_order' => 1],
            ['name' => 'Nusantara Medical Center', 'logo_path' => '/images/partners/partner-2.svg', 'url' => null, 'sort_order' => 2],
            ['name' => 'Karya Prima Konsultan', 'logo_path' => '/images/partners/partner-3.svg', 'url' => null, 'sort_order' => 3],
            ['name' => 'Sentra Niaga Retail', 'logo_path' => '/images/partners/partner-4.svg', 'url' => null, 'sort_order' => 4],
            ['name' => 'Bina Talenta Academy', 'logo_path' => '/images/partners/partner-5.svg', 'url' => null, 'sort_order' => 5],
            ['name' => 'Lestari Energi Solusi', 'logo_path' => '/images/partners/partner-6.svg', 'url' => null, 'sort_order' => 6],
            ['name' => 'Puri Konvensi Hall', 'logo_path' => '/images/partners/partner-7.svg', 'url' => null, 'sort_order' => 7],
            ['name' => 'Citra Kuliner Nusantara', 'logo_path' => '/images/partners/partner-8.svg', 'url' => null, 'sort_order' => 8],
            ['name' => 'Mitra Digital Sistem', 'logo_path' => '/images/partners/partner-9.svg', 'url' => null, 'sort_order' => 9],
        ];

        foreach ($partners as $partner) {
            Partner::query()->updateOrCreate(
                ['name' => $partner['name']],
                [
                    'logo_path' => $partner['logo_path'],
                    'url' => $partner['url'],
                    'sort_order' => $partner['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
