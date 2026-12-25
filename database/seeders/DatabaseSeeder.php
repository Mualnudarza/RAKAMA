<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with neutral white-label RAKAMA data.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SiteSettingSeeder::class,
            HeroSlideSeeder::class,
            MetricSeeder::class,
            PartnerSeeder::class,
            CategorySeeder::class,
            PageSeeder::class,
            ProfileStructureSeeder::class,
            FacilitiesStructureSeeder::class,
            GovernanceStructureSeeder::class,
            PartnershipStructureSeeder::class,
            BusinessUnitSeeder::class,
            PostSeeder::class,
            ContactMessageSeeder::class,
            PageViewSeeder::class,
        ]);
    }
}
