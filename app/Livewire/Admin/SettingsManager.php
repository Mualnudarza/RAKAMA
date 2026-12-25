<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\ValidatesSafeUrl;
use App\Services\MediaStorageService;
use App\Services\SiteSettingsService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

final class SettingsManager extends Component
{
    use ValidatesSafeUrl;
    use WithFileUploads;

    // Brand
    public string $brand_name = '';

    public string $brand_tagline_id = '';

    public string $brand_tagline_en = '';

    public string $brand_description_id = '';

    public string $brand_description_en = '';

    public string $brand_logo = '';

    public string $brand_logo_white = '';

    public mixed $brand_logo_upload = null;

    public mixed $brand_logo_white_upload = null;

    // Contact
    public string $contact_location_id = '';

    public string $contact_location_en = '';

    public string $contact_address_id = '';

    public string $contact_address_en = '';

    public string $contact_phone = '';

    public string $contact_whatsapp = '';

    public string $contact_email = '';

    public string $contact_security_email = '';

    public string $contact_hours_id = '';

    public string $contact_hours_en = '';

    // Social
    public string $social_instagram = '';

    public string $social_youtube = '';

    public string $social_linkedin = '';

    // Map & Documents
    public string $map_embed_url = '';

    public string $map_coordinates = '';

    public string $survey_url = '';

    public string $compro_pdf_url = '';

    public mixed $compro_pdf_upload = null;

    // Footer
    public string $footer_copyright_id = '';

    public string $footer_copyright_en = '';

    public string $footer_disclaimer_id = '';

    public string $footer_disclaimer_en = '';

    public function mount(SiteSettingsService $settings): void
    {
        Gate::authorize('manage-settings');
        $this->loadSettings($settings);
    }

    public function saveSettings(SiteSettingsService $settings, MediaStorageService $media): void
    {
        Gate::authorize('manage-settings');

        $this->validate([
            'brand_name' => ['required', 'string', 'max:120'],
            'brand_tagline_id' => ['nullable', 'string', 'max:200'],
            'brand_tagline_en' => ['nullable', 'string', 'max:200'],
            'brand_description_id' => ['nullable', 'string', 'max:1000'],
            'brand_description_en' => ['nullable', 'string', 'max:1000'],
            'brand_logo_upload' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ],
            'brand_logo_white_upload' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ],
            'contact_location_id' => ['nullable', 'string', 'max:160'],
            'contact_location_en' => ['nullable', 'string', 'max:160'],
            'contact_address_id' => ['nullable', 'string', 'max:500'],
            'contact_address_en' => ['nullable', 'string', 'max:500'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_whatsapp' => ['nullable', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:191'],
            'contact_security_email' => ['nullable', 'email', 'max:191'],
            'contact_hours_id' => ['nullable', 'string', 'max:160'],
            'contact_hours_en' => ['nullable', 'string', 'max:160'],
            'social_instagram' => ['nullable', 'string', 'max:255', $this->safeUrlRule(false)],
            'social_youtube' => ['nullable', 'string', 'max:255', $this->safeUrlRule(false)],
            'social_linkedin' => ['nullable', 'string', 'max:255', $this->safeUrlRule(false)],
            'map_embed_url' => ['nullable', 'string', 'max:500', $this->safeUrlRule(false)],
            'map_coordinates' => ['nullable', 'string', 'max:80'],
            'survey_url' => ['nullable', 'string', 'max:255', $this->safeUrlRule(true)],
            'compro_pdf_upload' => [
                'nullable',
                'file',
                'mimes:pdf',
                'mimetypes:application/pdf',
                'max:10240',
            ],
            'footer_copyright_id' => ['nullable', 'string', 'max:255'],
            'footer_copyright_en' => ['nullable', 'string', 'max:255'],
            'footer_disclaimer_id' => ['nullable', 'string', 'max:600'],
            'footer_disclaimer_en' => ['nullable', 'string', 'max:600'],
        ]);

        $newUploads = [];
        $oldFilesToDelete = [];

        $nextBrandLogo = $this->brand_logo;
        $nextBrandLogoWhite = $this->brand_logo_white;
        $nextComproPdfUrl = $this->compro_pdf_url;

        try {
            if ($this->brand_logo_upload !== null) {
                $storedPath = $media->storeImage($this->brand_logo_upload, 'brand');
                $newUploads[] = $storedPath;
                $oldDiskPath = $this->extractPublicDiskPath($this->brand_logo);
                if ($oldDiskPath !== null) {
                    $oldFilesToDelete[] = $oldDiskPath;
                }
                $nextBrandLogo = Storage::disk(MediaStorageService::DISK)->url($storedPath);
            }

            if ($this->brand_logo_white_upload !== null) {
                $storedPath = $media->storeImage($this->brand_logo_white_upload, 'brand');
                $newUploads[] = $storedPath;
                $oldDiskPath = $this->extractPublicDiskPath($this->brand_logo_white);
                if ($oldDiskPath !== null) {
                    $oldFilesToDelete[] = $oldDiskPath;
                }
                $nextBrandLogoWhite = Storage::disk(MediaStorageService::DISK)->url($storedPath);
            }

            if ($this->compro_pdf_upload !== null) {
                $storedPath = $media->storeDocument($this->compro_pdf_upload, 'documents');
                $newUploads[] = $storedPath;
                $oldDiskPath = $this->extractPublicDiskPath($this->compro_pdf_url);
                if ($oldDiskPath !== null) {
                    $oldFilesToDelete[] = $oldDiskPath;
                }
                $nextComproPdfUrl = Storage::disk(MediaStorageService::DISK)->url($storedPath);
            }

            $entries = [
                ['brand_name', $this->brand_name, $this->brand_name, 'brand', 'text'],
                ['brand_tagline', $this->brand_tagline_id, $this->brand_tagline_en, 'brand', 'text'],
                ['brand_description', $this->brand_description_id, $this->brand_description_en, 'brand', 'textarea'],
                ['brand_logo', $nextBrandLogo, $nextBrandLogo, 'brand', 'image'],
                ['brand_logo_white', $nextBrandLogoWhite, $nextBrandLogoWhite, 'brand', 'image'],
                ['contact_location', $this->contact_location_id, $this->contact_location_en, 'contact', 'text'],
                ['contact_address', $this->contact_address_id, $this->contact_address_en, 'contact', 'textarea'],
                ['contact_phone', $this->contact_phone, $this->contact_phone, 'contact', 'text'],
                ['contact_whatsapp', $this->contact_whatsapp, $this->contact_whatsapp, 'contact', 'text'],
                ['contact_email', $this->contact_email, $this->contact_email, 'contact', 'email'],
                ['contact_security_email', $this->contact_security_email, $this->contact_security_email, 'contact', 'email'],
                ['contact_hours', $this->contact_hours_id, $this->contact_hours_en, 'contact', 'text'],
                ['social_instagram', $this->social_instagram, $this->social_instagram, 'social', 'url'],
                ['social_youtube', $this->social_youtube, $this->social_youtube, 'social', 'url'],
                ['social_linkedin', $this->social_linkedin, $this->social_linkedin, 'social', 'url'],
                ['map_embed_url', $this->map_embed_url, $this->map_embed_url, 'map', 'embed'],
                ['map_coordinates', $this->map_coordinates, $this->map_coordinates, 'map', 'text'],
                ['survey_url', $this->survey_url, $this->survey_url, 'documents', 'url'],
                ['compro_pdf_url', $nextComproPdfUrl, $nextComproPdfUrl, 'documents', 'file'],
                ['footer_copyright', $this->footer_copyright_id, $this->footer_copyright_en, 'footer', 'text'],
                ['footer_disclaimer', $this->footer_disclaimer_id, $this->footer_disclaimer_en, 'footer', 'textarea'],
            ];

            DB::transaction(static function () use ($settings, $entries): void {
                foreach ($entries as [$key, $valueId, $valueEn, $group, $type]) {
                    $settings->set($key, trim($valueId), trim($valueEn), $group, $type);
                }
            });
        } catch (Throwable $exception) {
            foreach ($newUploads as $newPath) {
                $media->delete($newPath);
            }

            throw $exception;
        }

        foreach ($oldFilesToDelete as $oldPath) {
            $media->delete($oldPath);
        }

        $this->brand_logo = $nextBrandLogo;
        $this->brand_logo_white = $nextBrandLogoWhite;
        $this->compro_pdf_url = $nextComproPdfUrl;
        $this->brand_logo_upload = null;
        $this->brand_logo_white_upload = null;
        $this->compro_pdf_upload = null;

        $settings->flush();
        $this->dispatch('notify', message: __('site.admin.settings_flushed'), type: 'success');
    }

    public function render(): View
    {
        Gate::authorize('manage-settings');

        return view('livewire.admin.settings-manager')
            ->layout('layouts.admin', ['title' => __('site.admin.settings')]);
    }

    private function loadSettings(SiteSettingsService $settings): void
    {
        $grouped = $settings->allGrouped();
        $flat = [];
        foreach ($grouped as $items) {
            foreach ($items as $entry) {
                $flat[$entry['key']] = $entry;
            }
        }

        $valId = static fn (string $key): string => (string) ($flat[$key]['value_id'] ?? '');
        $valEn = static fn (string $key): string => (string) ($flat[$key]['value_en'] ?? '');

        $this->brand_name = $valId('brand_name');
        $this->brand_tagline_id = $valId('brand_tagline');
        $this->brand_tagline_en = $valEn('brand_tagline');
        $this->brand_description_id = $valId('brand_description');
        $this->brand_description_en = $valEn('brand_description');
        $this->brand_logo = $valId('brand_logo');
        $this->brand_logo_white = $valId('brand_logo_white');

        $this->contact_location_id = $valId('contact_location');
        $this->contact_location_en = $valEn('contact_location');
        $this->contact_address_id = $valId('contact_address');
        $this->contact_address_en = $valEn('contact_address');
        $this->contact_phone = $valId('contact_phone');
        $this->contact_whatsapp = $valId('contact_whatsapp');
        $this->contact_email = $valId('contact_email');
        $this->contact_security_email = $valId('contact_security_email');
        $this->contact_hours_id = $valId('contact_hours');
        $this->contact_hours_en = $valEn('contact_hours');

        $this->social_instagram = $valId('social_instagram');
        $this->social_youtube = $valId('social_youtube');
        $this->social_linkedin = $valId('social_linkedin');

        $this->map_embed_url = $valId('map_embed_url');
        $this->map_coordinates = $valId('map_coordinates');
        $this->survey_url = $valId('survey_url');
        $this->compro_pdf_url = $valId('compro_pdf_url');

        $this->footer_copyright_id = $valId('footer_copyright');
        $this->footer_copyright_en = $valEn('footer_copyright');
        $this->footer_disclaimer_id = $valId('footer_disclaimer');
        $this->footer_disclaimer_en = $valEn('footer_disclaimer');
    }

    private function extractPublicDiskPath(string $url): ?string
    {
        $path = parse_url($url, PHP_URL_PATH);
        if (! is_string($path) || ! str_starts_with($path, '/storage/')) {
            return null;
        }

        $relative = ltrim(substr($path, strlen('/storage/')), '/');

        return ($relative !== '' && ! str_contains($relative, '..')) ? $relative : null;
    }
}
