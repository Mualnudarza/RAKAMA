<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Models\BusinessUnit;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

final class BusinessUnitDirectory extends Component
{
    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'tipe', except: '')]
    public string $entityType = '';

    #[Url(as: 'kategori', except: '')]
    public string $categorySlug = '';

    public function setEntityType(string $type): void
    {
        if ($type !== '' && ! in_array($type, BusinessUnit::ENTITY_TYPES, true)) {
            $type = '';
        }

        $this->entityType = $type;
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->entityType = '';
        $this->categorySlug = '';
    }

    public function render(): View
    {
        $categories = Category::query()
            ->ofType(Category::TYPE_BUSINESS_UNIT)
            ->ordered()
            ->get();

        $trimmed = trim($this->search);

        $units = BusinessUnit::query()
            ->published()
            ->with('category')
            ->when(
                in_array($this->entityType, BusinessUnit::ENTITY_TYPES, true),
                fn ($query) => $query->ofEntityType($this->entityType)
            )
            ->when(
                $this->categorySlug !== '',
                fn ($query) => $query->whereHas('category', fn ($cat) => $cat->where('slug', $this->categorySlug))
            )
            ->when($trimmed !== '', function ($query) use ($trimmed): void {
                $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $trimmed);
                $like = '%'.$escaped.'%';
                $query->where(function ($sub) use ($like): void {
                    $sub->where('name_id', 'like', $like)
                        ->orWhere('name_en', 'like', $like)
                        ->orWhere('summary_id', 'like', $like)
                        ->orWhere('summary_en', 'like', $like);
                });
            })
            ->ordered()
            ->get();

        return view('livewire.public.business-unit-directory', [
            'units' => $units,
            'categories' => $categories,
        ]);
    }
}
