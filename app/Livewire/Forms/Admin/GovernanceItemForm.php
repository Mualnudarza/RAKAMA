<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\Models\GovernanceItem;
use Livewire\Form;

final class GovernanceItemForm extends Form
{
    use ValidatesSafeUrl;

    public string $code = '';

    public string $period = '';

    public string $value_text = '';

    public string $title_id = '';

    public string $title_en = '';

    public string $subtitle_id = '';

    public string $subtitle_en = '';

    public string $description_id = '';

    public string $description_en = '';

    public ?string $existing_image_path = null;

    public bool $remove_image = false;

    public mixed $image_upload = null;

    public string $file_path_input = '';

    public ?string $existing_file_path = null;

    public bool $remove_file = false;

    public mixed $file_upload = null;

    public int $sort_order = 0;

    public bool $is_active = true;

    /**
     * @return array<string, list<mixed>>
     */
    public function rulesFor(string $type): array
    {
        $common = [
            'sort_order' => ['integer', 'min:0', 'max:99999'],
            'is_active' => ['boolean'],
        ];

        return match ($type) {
            GovernanceItem::TYPE_STRATEGIC_PLAN => [
                ...$common,
                'code' => ['nullable', 'string', 'max:40'],
                'title_id' => ['required', 'string', 'max:200'],
                'title_en' => ['nullable', 'string', 'max:200'],
                'description_id' => ['required', 'string', 'max:5000'],
                'description_en' => ['nullable', 'string', 'max:5000'],
            ],
            GovernanceItem::TYPE_SOP => [
                ...$common,
                'code' => ['required', 'string', 'max:40'],
                'title_id' => ['required', 'string', 'max:200'],
                'title_en' => ['nullable', 'string', 'max:200'],
                'subtitle_id' => ['nullable', 'string', 'max:160'],
                'subtitle_en' => ['nullable', 'string', 'max:160'],
                'remove_image' => ['boolean'],
                'image_upload' => [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'mimetypes:image/jpeg,image/png,image/webp',
                    'max:2048',
                ],
                'remove_file' => ['boolean'],
                'file_path_input' => ['nullable', 'string', 'max:255', $this->safeUrlRule(true)],
                'file_upload' => [
                    'nullable',
                    'file',
                    'mimes:pdf',
                    'mimetypes:application/pdf',
                    'max:10240',
                ],
            ],
            GovernanceItem::TYPE_FINANCIAL_REPORT => [
                ...$common,
                'period' => ['required', 'string', 'max:40'],
                'title_id' => ['required', 'string', 'max:200'],
                'title_en' => ['nullable', 'string', 'max:200'],
                'subtitle_id' => ['nullable', 'string', 'max:160'],
                'subtitle_en' => ['nullable', 'string', 'max:160'],
                'remove_file' => ['boolean'],
                'file_path_input' => ['nullable', 'string', 'max:255', $this->safeUrlRule(true)],
                'file_upload' => [
                    'nullable',
                    'file',
                    'mimes:pdf',
                    'mimetypes:application/pdf',
                    'max:10240',
                ],
            ],
            GovernanceItem::TYPE_PNBP_METRIC => [
                ...$common,
                'value_text' => ['required', 'string', 'max:40'],
                'description_id' => ['required', 'string', 'max:1000'],
                'description_en' => ['nullable', 'string', 'max:1000'],
            ],
            default => $common,
        };
    }

    public function fillFromModel(GovernanceItem $item): void
    {
        $this->code = (string) ($item->code ?? '');
        $this->period = (string) ($item->period ?? '');
        $this->value_text = (string) ($item->value_text ?? '');
        $this->title_id = (string) ($item->title_id ?? '');
        $this->title_en = (string) ($item->title_en ?? '');
        $this->subtitle_id = (string) ($item->subtitle_id ?? '');
        $this->subtitle_en = (string) ($item->subtitle_en ?? '');
        $this->description_id = (string) ($item->description_id ?? '');
        $this->description_en = (string) ($item->description_en ?? '');
        $this->existing_image_path = $item->image_path;
        $this->remove_image = false;
        $this->image_upload = null;
        $this->existing_file_path = $item->file_path;
        $this->file_path_input = (string) ($item->file_path ?? '');
        $this->remove_file = false;
        $this->file_upload = null;
        $this->sort_order = $item->sort_order;
        $this->is_active = $item->is_active;
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->sort_order = 0;
        $this->is_active = true;
        $this->remove_image = false;
        $this->remove_file = false;
    }
}
