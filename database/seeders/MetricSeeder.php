<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Metric;
use Illuminate\Database\Seeder;

final class MetricSeeder extends Seeder
{
    public function run(): void
    {
        $metrics = [
            [
                'value_text' => '15+',
                'numeric_target' => 15,
                'prefix' => '',
                'suffix' => '+',
                'label_id' => 'Unit Usaha & Layanan Aktif',
                'label_en' => 'Active Business & Service Units',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'value_text' => '100%',
                'numeric_target' => 100,
                'prefix' => '',
                'suffix' => '%',
                'label_id' => 'Kepatuhan Tata Kelola & SOP',
                'label_en' => 'Governance & SOP Compliance',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'value_text' => 'Rp40 M+',
                'numeric_target' => 40,
                'prefix' => 'Rp',
                'suffix' => ' M+',
                'label_id' => 'Target Kontribusi Tahunan',
                'label_en' => 'Annual Contribution Target',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'value_text' => '98%',
                'numeric_target' => 98,
                'prefix' => '',
                'suffix' => '%',
                'label_id' => 'Indeks Kepuasan Layanan',
                'label_en' => 'Service Satisfaction Index',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($metrics as $metric) {
            Metric::query()->updateOrCreate(
                ['sort_order' => $metric['sort_order']],
                $metric
            );
        }
    }
}
