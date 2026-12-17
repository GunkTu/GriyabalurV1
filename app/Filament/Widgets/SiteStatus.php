<?php

namespace App\Filament\Widgets;

use App\Cms\ContentRepository;
use App\Models\ContentLog;
use App\Models\Setting;
use Filament\Widgets\Widget;

class SiteStatus extends Widget
{
    protected string $view = 'filament.widgets.site-status';

    protected static ?int $sort = -10;

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $repo = app(ContentRepository::class);

        return [
            'version' => $repo->currentPublished()->version,
            'publishedAt' => $repo->currentPublished()->published_at,
            'dirty' => $repo->hasUnpublishedChanges(),
            'maintenance' => (bool) Setting::read('maintenance.enabled', false),
            'indexable' => (bool) Setting::read('site.indexable', false),
            'isAdmin' => (bool) auth()->user()?->isAdmin(),
            'logs' => ContentLog::query()->with('user')->latest('id')->limit(8)->get(),
        ];
    }
}
