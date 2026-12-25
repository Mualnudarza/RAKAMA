<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AuthController;
use App\Livewire\Admin\BusinessUnitManager;
use App\Livewire\Admin\CategoryManager;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\ExecutiveManager;
use App\Livewire\Admin\FacilityManager;
use App\Livewire\Admin\GovernanceManager;
use App\Livewire\Admin\HeroSlideManager;
use App\Livewire\Admin\MessageInbox;
use App\Livewire\Admin\MetricManager;
use App\Livewire\Admin\MilestoneManager;
use App\Livewire\Admin\PageManager;
use App\Livewire\Admin\PartnerManager;
use App\Livewire\Admin\PostManager;
use App\Livewire\Admin\SettingsManager;
use App\Livewire\Admin\UserManager;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.attempt');

    // Use active.user alone because Laravel's Authenticate middleware runs earlier
    // by priority and tries to redirect guests to an undefined route('login').
    // EnsureUserIsActive enforces both Auth::check() and user->is_active.
    Route::middleware(['active.user'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', Dashboard::class)->name('dashboard');
        Route::get('/pages', PageManager::class)->name('pages.index');
        Route::get('/executives', ExecutiveManager::class)->name('executives.index');
        Route::get('/milestones', MilestoneManager::class)->name('milestones.index');
        Route::get('/business-units', BusinessUnitManager::class)->name('business-units.index');
        Route::get('/governance', GovernanceManager::class)->name('governance.index');
        Route::get('/facilities', FacilityManager::class)->name('facilities.index');
        Route::get('/partners', PartnerManager::class)->name('partners.index');
        Route::get('/metrics', MetricManager::class)->name('metrics.index');
        Route::get('/posts', PostManager::class)->name('posts.index');
        Route::get('/categories', CategoryManager::class)->name('categories.index');
        Route::get('/hero-slides', HeroSlideManager::class)->name('hero-slides.index');
        Route::get('/messages', MessageInbox::class)->name('messages.index');

        Route::get('/settings', SettingsManager::class)
            ->middleware('role:admin')
            ->name('settings.index');
        Route::get('/users', UserManager::class)
            ->middleware('role:admin')
            ->name('users.index');
    });
});
