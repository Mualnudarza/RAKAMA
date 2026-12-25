<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\Models\Metric;
use Livewire\Form;

final class MetricForm extends Form
{
    public string $value_text = '';

    public ?int $numeric_target = null;

    public string $prefix = '';

    public string $suffix = '';

    public string $label_id = '';

    public string $label_en = '';

    public int $sort_order = 0;

    public bool $is_active = true;

    /**
     * @return array<string, list<mixed>>
     */
    public function rulesFor(): array
    {
        return [
            'value_text' => ['required', 'string', 'max:40'],
            'numeric_target' => ['nullable', 'integer', 'min:0', 'max:999999999999'],
            'prefix' => ['nullable', 'string', 'max:20'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'label_id' => ['required', 'string', 'max:120'],
            'label_en' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['integer', 'min:0', 'max:99999'],
            'is_active' => ['boolean'],
        ];
    }

    public function fillFromModel(Metric $metric): void
    {
        $this->value_text = $metric->value_text;
        $this->numeric_target = $metric->numeric_target;
        $this->prefix = (string) ($metric->prefix ?? '');
        $this->suffix = (string) ($metric->suffix ?? '');
        $this->label_id = $metric->label_id;
        $this->label_en = (string) ($metric->label_en ?? '');
        $this->sort_order = $metric->sort_order;
        $this->is_active = $metric->is_active;
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->is_active = true;
        $this->sort_order = 0;
    }
}
