<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\BusinessUnit;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Services\AnalyticsService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

final class Dashboard extends Component
{
    public int $trendDays = 30;

    public function mount(): void
    {
        Gate::authorize('manage-content');
    }

    public function setTrendDays(int $days): void
    {
        Gate::authorize('manage-content');
        $this->trendDays = in_array($days, [14, 30], true) ? $days : 30;
    }

    public function render(AnalyticsService $analyticsService): View
    {
        Gate::authorize('manage-content');

        $days = in_array($this->trendDays, [14, 30], true) ? $this->trendDays : 30;
        $summary = $analyticsService->dashboardSummary($days);

        $maxViews = 1;
        foreach ($summary['daily_trend'] as $point) {
            if ($point['views'] > $maxViews) {
                $maxViews = $point['views'];
            }
        }

        $totalUnits = BusinessUnit::query()->published()->count();
        $totalPosts = Post::query()->published()->count();
        $unreadCount = ContactMessage::query()->unread()->count();
        $recentUnreadMessages = ContactMessage::query()
            ->unread()
            ->recent()
            ->limit(5)
            ->get(['id', 'name', 'email', 'subject', 'created_at']);

        return view('livewire.admin.dashboard', [
            'summary' => $summary,
            'maxViews' => $maxViews,
            'totalUnits' => $totalUnits,
            'totalPosts' => $totalPosts,
            'unreadCount' => $unreadCount,
            'recentUnreadMessages' => $recentUnreadMessages,
        ])->layout('layouts.admin', ['title' => __('site.admin.dashboard')]);
    }
}
