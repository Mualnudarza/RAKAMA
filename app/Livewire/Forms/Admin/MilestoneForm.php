<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\Models\ProfileMilestone;
use Livewire\Form;

final class MilestoneForm extends Form
{
    public string $period = '';

    public string $title_id = '';

    public string $title_en = '';

    public string $description_id = '';

    public string $description_en = '';

    public int $sort_order = 0;

    public bool $is_active = true;

    /**
     * @return array<string, list<mixed>>
     */
    public function rulesFor(): array
    {
        return [
            'period' => ['required', 'string', 'max:60'],
            'title_id' => ['required', 'string', 'max:180'],
            'title_en' => ['nullable', 'string', 'max:180'],
            'description_id' => ['nullable', 'string', 'max:3000'],
            'description_en' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['integer', 'min:0', 'max:99999'],
            'is_active' => ['boolean'],
        ];
    }

    public function fillFromModel(ProfileMilestone $milestone): void
    {
        $this->period = $milestone->period;
        $this->title_id = $milestone->title_id;
        $this->title_en = (string) ($milestone->title_en ?? '');
        $this->description_id = (string) ($milestone->description_id ?? '');
        $this->description_en = (string) ($milestone->description_en ?? '');
        $this->sort_order = $milestone->sort_order;
        $this->is_active = $milestone->is_active;
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->is_active = true;
        $this->sort_order = 0;
    }
}
